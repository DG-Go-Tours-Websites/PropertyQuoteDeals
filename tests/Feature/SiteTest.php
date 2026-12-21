<?php

namespace Tests\Feature;

use App\Mail\EnquiryReceived;
use App\Mail\LeadForCompany;
use App\Mail\NewEnquiry;
use App\Models\Category;
use App\Models\Company;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use App\Services\LeadSheet;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    private const PEST = 'http://pestcontrol.localhost';

    private const DRAIN = 'http://draincleaning.localhost';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
        config(['site.recaptcha.site_key' => 'site', 'site.recaptcha.secret' => 'secret', 'services.ghl.token' => null, 'services.ghl.location_id' => null]);
    }

    private function captcha(bool $passes = true): void
    {
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => $passes])]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'problem' => 'Rats', 'property_type' => 'House', 'urgency' => 'This week', 'county' => 'Westmeath', 'town' => 'Mullingar',
            'answers' => ['location_in_property' => 'Kitchen', 'children_pets' => 'Pets'],
            'first_name' => 'Aoife', 'last_name' => 'Murphy', 'phone' => '087 123 4567', 'email' => 'aoife@example.com', 'consent' => '1',
            'g-recaptcha-response' => 'token',
            'attr_last' => json_encode(['utm_source' => 'google', 'gclid' => 'abc123', 'evil' => 'x']),
        ], $overrides);
    }

    private function submit(array $payload)
    {
        return $this->from(self::PEST.'/')->post(self::PEST.'/enquiry/pest-control', $payload);
    }

    public function test_the_stairlift_and_wetroom_sites_work_end_to_end(): void
    {
        $this->captcha();
        Mail::fake();

        $stair = $this->get('http://stairlifts.localhost/')->assertOk()->assertSee('Wheelchair Stairlift Quotes Ireland')->assertSee('Need a wet room too?')->assertSee('Do you own the home?', false);
        $this->assertSame(1, substr_count($stair->getContent(), '<h1'));
        $this->get('http://wetrooms.localhost/')->assertOk()->assertSee('Wetroom Conversion Quotes Ireland')->assertSee('Need a stairlift too?');
        $this->get('http://localhost/')->assertOk()->assertSee('Wheelchair Stairlifts')->assertSee('Wetroom Conversions');

        $this->from('http://stairlifts.localhost/')->post('http://stairlifts.localhost/enquiry/wheelchair-stairlifts', $this->payload([
            'problem' => 'Seated stairlift', 'property_type' => 'I own it', 'urgency' => 'In the next month',
            'answers' => ['stairs_type' => 'Curved', 'steps' => '10 to 15', 'who_uses' => 'Can transfer to a seat', 'inside_outside' => 'Inside'],
        ]))->assertRedirect('http://stairlifts.localhost/thank-you');
        $this->from('http://wetrooms.localhost/')->post('http://wetrooms.localhost/enquiry/wetroom-conversions', $this->payload([
            'problem' => 'Bath to a wet room', 'property_type' => 'I own it', 'urgency' => 'Just getting prices',
            'answers' => ['who_for' => 'General upgrade', 'bathroom_floor' => 'Upstairs', 'room_size' => 'Medium (3 to 5 m²)', 'grant' => 'Thinking about it'],
        ]))->assertRedirect('http://wetrooms.localhost/thank-you');

        $this->assertSame(['Wetroom Conversions', 'Wheelchair Stairlifts'], Enquiry::with('category')->get()->map(fn ($e) => $e->category->name)->sort()->values()->all());
        $this->post('http://stairlifts.localhost/enquiry/wheelchair-stairlifts', $this->payload(['problem' => 'Rats']))->assertSessionHasErrors('problem');
    }

    public function test_each_host_serves_its_own_page_with_one_h1(): void
    {
        foreach (['http://localhost/' => 'Get Up to 3 Free Quotes', self::PEST.'/' => 'Got Pests?', self::DRAIN.'/' => 'Blocked Drain?'] as $url => $heading) {
            $html = $this->get($url)->assertOk()->assertSee($heading)->getContent();
            $this->assertSame(1, substr_count($html, '<h1'), $url);
        }
        $this->get(self::PEST.'/')->assertDontSee('Septic Tank Emptying');
        $this->get('http://unknown.localhost/')->assertNotFound();
        $this->get(self::PEST.'/about')->assertRedirect('http://localhost/about');
        $this->get(self::PEST.'/admin/login')->assertRedirect('http://localhost/admin/login');
    }

    public function test_every_public_page_loads(): void
    {
        foreach (['/faqs', '/reviews', '/contact', '/about', '/privacy-policy', '/terms', '/thank-you', '/sitemap.xml', '/robots.txt'] as $path) {
            $this->get('http://localhost'.$path)->assertOk();
        }
        foreach (['/faqs', '/services', '/sitemap.xml', '/robots.txt'] as $path) {
            $this->get(self::DRAIN.$path)->assertOk();
        }
        $this->get('http://localhost/nope')->assertNotFound()->assertSee('Page not found');
    }

    public function test_draft_service_pages_need_the_preview_token(): void
    {
        $service = Service::where('slug', 'bed-bugs')->firstOrFail();
        $this->get(self::PEST.'/services/bed-bugs')->assertNotFound();
        $this->get(self::PEST.'/services/bed-bugs?preview='.$service->previewToken())->assertOk()->assertSee('noindex');

        $service->update(['is_published' => true]);
        $this->get(self::PEST.'/services/bed-bugs')->assertOk()->assertDontSee('noindex');
        $this->get(self::PEST.'/sitemap.xml')->assertSee('/services/bed-bugs');
        $this->get(self::DRAIN.'/services/bed-bugs')->assertNotFound();
    }

    public function test_a_valid_enquiry_is_saved_with_consent_and_attribution(): void
    {
        $this->captcha();
        Mail::fake();
        Storage::fake('local');
        Setting::put('notification_emails', 'team@example.com');

        $this->submit($this->payload(['photos' => [UploadedFile::fake()->image('rat.jpg')]]))->assertRedirect(self::PEST.'/thank-you');

        $enquiry = Enquiry::firstOrFail();
        $this->assertSame('Kitchen', $enquiry->answers['location_in_property']);
        $this->assertTrue($enquiry->consent);
        $this->assertStringContainsString('pest control companies', $enquiry->consent_text);
        $this->assertNotNull($enquiry->consented_at);
        $this->assertNotNull($enquiry->ip);
        $this->assertSame(self::PEST.'/', $enquiry->page_url);
        $this->assertSame(['utm_source' => 'google', 'gclid' => 'abc123'], $enquiry->last_touch);
        $this->assertSame('disabled', $enquiry->crm_status);
        $this->assertCount(1, $enquiry->files);
        Mail::assertQueued(NewEnquiry::class);
        Mail::assertQueued(EnquiryReceived::class);
    }

    public function test_email_is_optional(): void
    {
        $this->captcha();
        Mail::fake();
        $this->submit($this->payload(['email' => '']))->assertRedirect(self::PEST.'/thank-you');
        $this->assertNull(Enquiry::firstOrFail()->email);
        Mail::assertNotQueued(EnquiryReceived::class);
    }

    public function test_optional_sections_stay_hidden_until_filled_in(): void
    {
        $this->get(self::PEST.'/')->assertSee('Ringing Round vs One Form')->assertSee('Before You Accept a Quote')
            ->assertDontSee('How We Check Companies')->assertDontSee('Areas We Cover')->assertDontSee('Behind Property Quote Deals');

        Setting::put('checks_text', "Insurance\nTrading address");
        Setting::put('coverage_areas', 'Westmeath');
        Setting::put('about_name', 'Sample Person');
        Setting::put('about_text', 'Sample text.');

        foreach (['http://localhost/', self::PEST.'/'] as $url) {
            $this->get($url)->assertSee('How We Check Companies')->assertSee('Trading address')->assertSee('Areas We Cover')->assertSee('Sample Person');
        }
    }

    public function test_settings_accept_and_remove_a_photo(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $required = ['brand_name' => 'Property Quote Deals', 'home_h1' => 'Heading', 'home_intro' => 'Intro'];

        $this->put('http://localhost/admin/settings', $required + ['about_photo' => UploadedFile::fake()->image('me.jpg', 800, 800)])->assertSessionHasNoErrors();
        $this->assertNotEmpty(Setting::get('about_photo'));

        $this->put('http://localhost/admin/settings', $required + ['about_photo_remove' => '1'])->assertSessionHasNoErrors();
        $this->assertEmpty(Setting::get('about_photo'));
    }

    public function test_the_conversion_fires_once(): void
    {
        $this->captcha();
        Mail::fake();
        $this->submit($this->payload());

        $this->get(self::PEST.'/thank-you')->assertSee('generate_lead');
        $this->get(self::PEST.'/thank-you')->assertDontSee('generate_lead');
    }

    public function test_the_meta_pixel_is_off_until_set_and_never_doubled(): void
    {
        $this->get(self::PEST.'/')->assertDontSee('fbq');

        Setting::put('meta_pixel_id', '477674176286892');
        foreach (['http://localhost/', self::PEST.'/', self::DRAIN.'/', self::PEST.'/faqs'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, "n('init', '477674176286892')"), $url);
            $this->assertSame(1, substr_count($html, "n('track', 'PageView')"), $url);
            $this->assertSame(0, substr_count($html, "fbq('track', 'Lead'"), $url);
        }

        $this->captcha();
        Mail::fake();
        $this->submit($this->payload());
        $first = $this->get(self::PEST.'/thank-you')->getContent();
        $this->assertSame(1, substr_count($first, "fbq('track', 'Lead'"));
        $this->assertSame(1, substr_count($first, "n('track', 'PageView')"));
        $this->assertStringContainsString('eventID', $first);
        $this->assertSame(0, substr_count($this->get(self::PEST.'/thank-you')->getContent(), "fbq('track', 'Lead'"));
    }

    public function test_google_ads_tag_loads_once_and_the_conversion_fires_once_per_lead(): void
    {
        $this->assertStringNotContainsString('gtag/js', $this->get(self::PEST.'/')->getContent());

        Setting::put('google_ads_id', 'AW-18339912595');
        Setting::put('google_ads_conversion', 'AW-18339912595/MEAlCNydmtQcEJO3k6lE');
        Setting::put('google_ads_value', '1');
        foreach (['http://localhost/', self::PEST.'/', self::DRAIN.'/', self::PEST.'/faqs'] as $url) {
            $html = $this->get($url)->assertOk()->getContent();
            $this->assertSame(1, substr_count($html, 'gtag/js?id=AW-18339912595'), $url);
            $this->assertSame(1, substr_count($html, "gtag('config', 'AW-18339912595')"), $url);
            $this->assertSame(0, substr_count($html, "gtag('event', 'conversion'"), $url);
        }

        $this->captcha();
        Mail::fake();
        $this->submit($this->payload());
        $first = $this->get(self::PEST.'/thank-you')->getContent();
        $this->assertSame(1, substr_count($first, "gtag('event', 'conversion'"));
        $this->assertStringContainsString('AW-18339912595\/MEAlCNydmtQcEJO3k6lE', $first);
        $this->assertStringContainsString('"transaction_id":"PQD-', $first);
        $this->assertSame(0, substr_count($this->get(self::PEST.'/thank-you')->getContent(), "gtag('event', 'conversion'"));
    }

    public function test_google_ads_ids_must_be_in_the_right_shape(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $this->put('http://localhost/admin/settings', ['section' => 'tracking', 'google_ads_id' => 'GTM-123'])->assertSessionHasErrors('google_ads_id');
        $this->put('http://localhost/admin/settings', ['section' => 'tracking', 'google_ads_conversion' => '<script>'])->assertSessionHasErrors('google_ads_conversion');
        $this->put('http://localhost/admin/settings', ['section' => 'tracking', 'google_ads_id' => 'AW-18339912595', 'google_ads_conversion' => 'AW-18339912595/MEAlCNydmtQcEJO3k6lE', 'google_ads_value' => '1.0'])->assertSessionHasNoErrors();
        $this->assertSame('AW-18339912595', Setting::get('google_ads_id'));
    }

    public function test_settings_are_split_into_sections_that_save_on_their_own(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        foreach (['', '/business', '/home-seo', '/sections', '/tracking', '/integrations'] as $slug) {
            $this->get('http://localhost/admin/settings'.$slug)->assertOk();
        }
        $this->get('http://localhost/admin/settings/nope')->assertNotFound();

        $this->put('http://localhost/admin/settings', ['section' => 'tracking', 'gtm_id' => 'GTM-ABC1234'])->assertSessionHasNoErrors();
        $this->assertSame('GTM-ABC1234', Setting::get('gtm_id'));
    }

    public function test_meta_pixel_id_must_be_digits(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $required = ['brand_name' => 'Property Quote Deals', 'home_h1' => 'Heading', 'home_intro' => 'Intro'];

        $this->put('http://localhost/admin/settings', $required + ['meta_pixel_id' => '<script>'])->assertSessionHasErrors('meta_pixel_id');
        $this->put('http://localhost/admin/settings', $required + ['meta_pixel_id' => '477674176286892'])->assertSessionHasNoErrors();
        $this->assertSame('477674176286892', Setting::get('meta_pixel_id'));
    }

    public function test_every_enquiry_is_logged_to_the_backup_sheet_once(): void
    {
        config(['services.lead_sheet.url' => 'https://script.google.com/macros/s/test/exec', 'services.lead_sheet.secret' => 'shh']);
        Mail::fake();
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true]), 'script.google.com/*' => Http::response(['ok' => true])]);

        $this->submit($this->payload(['phone' => '+353 87 123 4567', 'details' => '=HYPERLINK("x")']))->assertRedirect(self::PEST.'/thank-you');

        $enquiry = Enquiry::first();
        $this->assertSame('synced', $enquiry->sheet_status);
        Http::assertSentCount(2);
        Http::assertSent(function ($request) use ($enquiry) {
            if (! str_contains($request->url(), 'script.google.com')) {
                return false;
            }
            $row = $request['row'];

            return $request['secret'] === 'shh' && $request['tab'] === 'Pest Control' && str_contains($row['answers'], 'Where is the problem?: Kitchen') && $row['ip'] !== '' && $row['reference'] === $enquiry->reference && $row['phone'] === '+353 87 123 4567'
                && $row['details'] === '=HYPERLINK("x")' && $row['utm_source'] === 'google' && $row['click_id'] === 'abc123'
                && $row['service'] === 'Pest Control' && array_keys($row) === LeadSheet::COLUMNS;
        });
    }

    public function test_a_sheet_failure_never_blocks_the_lead_and_is_retried(): void
    {
        config(['services.lead_sheet.url' => 'https://script.google.com/macros/s/test/exec', 'services.lead_sheet.secret' => 'shh']);
        Mail::fake();
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true]), 'script.google.com/*' => Http::sequence()->push(['ok' => false, 'error' => 'bad secret'])->push(['ok' => true])]);

        $this->submit($this->payload())->assertRedirect(self::PEST.'/thank-you');
        $enquiry = Enquiry::first();
        $this->assertSame('failed', $enquiry->sheet_status);
        $this->assertStringContainsString('bad secret', $enquiry->sheet_error);

        $dashboard = $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]))->get('http://localhost/admin')->getContent();
        $this->assertStringContainsString('not in the backup Google Sheet', $dashboard);

        $this->artisan('leads:sheet-sync')->assertSuccessful();
        $this->assertSame('synced', $enquiry->fresh()->sheet_status);
        $this->artisan('leads:sheet-sync')->assertSuccessful();
        Http::assertSent(fn ($r) => str_contains($r->url(), 'script.google.com'));
    }

    public function test_the_backup_sheet_is_skipped_when_not_configured(): void
    {
        $this->captcha();
        Mail::fake();
        $this->submit($this->payload())->assertRedirect(self::PEST.'/thank-you');

        $this->assertSame('disabled', Enquiry::first()->sheet_status);
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'script.google.com'));
    }

    public function test_the_last_step_asks_for_the_full_contact_details(): void
    {
        foreach ([self::PEST, self::DRAIN] as $host) {
            $html = $this->get($host.'/')->getContent();
            $contact = substr($html, strpos($html, 'data-name="contact"'));
            foreach (['first_name', 'last_name', 'email', 'phone', 'county', 'eircode', 'consent', 'g-recaptcha'] as $field) {
                $this->assertStringContainsString($field, $contact, "{$host} last step is missing {$field}");
            }
            $location = substr($html, strpos($html, 'data-name="location"'), strpos($html, 'data-name="contact"') - strpos($html, 'data-name="location"'));
            $this->assertStringNotContainsString('name="county"', $location);
        }

        $this->captcha();
        Mail::fake();
        $this->submit($this->payload(['last_name' => '']))->assertSessionHasErrors('last_name');
        $this->submit($this->payload(['last_name' => ' Murphy ', 'eircode' => 'N91 AB12']))->assertRedirect(self::PEST.'/thank-you');
        $enquiry = Enquiry::first();
        $this->assertSame('Murphy', $enquiry->last_name);
        $this->assertSame('Aoife Murphy', $enquiry->full_name);
    }

    public function test_the_sheet_can_be_connected_and_tested_from_the_admin(): void
    {
        $url = 'https://script.google.com/macros/s/AKfycbTEST123/exec';
        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        $page = 'http://localhost/admin/lead-sheet';

        $this->get($page)->assertOk()->assertSee('OFF')->assertSee('Pest Control');
        $this->put($page, ['url' => 'https://evil.example/exec', 'secret' => 'my-secret-123'])->assertSessionHasErrors('url');
        $this->put($page, ['url' => $url])->assertSessionHasErrors('secret');

        $this->put($page, ['url' => $url, 'secret' => 'my-secret-123'])->assertSessionHasNoErrors();
        $sheet = app(LeadSheet::class);
        $this->assertTrue($sheet->configured());
        $this->assertSame('my-secret-123', $sheet->secret());
        $this->assertNotSame('my-secret-123', Setting::get('lead_sheet_secret'));
        $this->get($page)->assertSee('ON')->assertDontSee('my-secret-123');

        // Saving again without a secret keeps the old one.
        $this->put($page, ['url' => $url])->assertSessionHasNoErrors();
        $this->assertSame('my-secret-123', app(LeadSheet::class)->secret());

        Http::fake(['script.google.com/*' => Http::sequence()
            ->push(['ok' => true])
            ->push(['ok' => false, 'error' => 'bad secret'])
            ->push('<html>Sign in</html>', 200)]);
        $this->post($page.'/test')->assertSessionHas('status');
        Http::assertSent(fn ($r) => $r['tab'] === 'Connection test' && $r['secret'] === 'my-secret-123');
        $this->post($page.'/test')->assertSessionHasErrors('test');
        $this->assertStringContainsString('secret does not match', session('errors')->first('test'));
        $this->post($page.'/test')->assertSessionHasErrors('test');
        $this->assertStringContainsString('did not answer like the script', session('errors')->first('test'));

        $this->delete($page)->assertSessionHas('status');
        $this->assertFalse(app(LeadSheet::class)->configured());
    }

    public function test_leads_from_before_the_sheet_was_connected_can_be_sent_from_the_admin(): void
    {
        $this->captcha();
        Mail::fake();
        $this->submit($this->payload());
        $this->assertSame('disabled', Enquiry::first()->sheet_status);

        $this->actingAs(User::factory()->create(['role' => 'admin', 'is_active' => true]));
        app(LeadSheet::class)->save('https://script.google.com/macros/s/AKfycbTEST123/exec', 'my-secret-123');
        Http::fake(['script.google.com/*' => Http::response(['ok' => true])]);

        $this->post('http://localhost/admin/lead-sheet/sync')->assertSessionHas('status');
        $this->assertSame('disabled', Enquiry::first()->sheet_status);
        $this->post('http://localhost/admin/lead-sheet/sync', ['past' => 1])->assertSessionHas('status');
        $this->assertSame('synced', Enquiry::first()->sheet_status);
    }

    public function test_only_admins_can_open_the_sheet_settings(): void
    {
        $this->actingAs(User::factory()->create(['role' => 'contributor', 'is_active' => true]));
        $this->get('http://localhost/admin/lead-sheet')->assertForbidden();
    }

    public function test_invalid_or_unverified_enquiries_are_rejected(): void
    {
        $this->captcha();
        $this->submit($this->payload(['consent' => null]))->assertSessionHasErrors('consent')->assertRedirect(self::PEST.'/#quote');
        $this->submit($this->payload(['problem' => 'Septic tank']))->assertSessionHasErrors('problem');
        $this->submit($this->payload(['answers' => []]))->assertSessionHasErrors('answers.location_in_property');
        $this->submit($this->payload(['phone' => 'call me']))->assertSessionHasErrors('phone');
        $this->submit($this->payload(['g-recaptcha-response' => null]))->assertSessionHasErrors('g-recaptcha-response');
        $this->assertSame(0, Enquiry::count());
    }

    public function test_a_failed_captcha_and_the_honeypot_save_nothing(): void
    {
        $this->captcha(false);
        $this->submit($this->payload())->assertSessionHasErrors('g-recaptcha-response');

        $this->submit($this->payload(['website' => 'http://spam.test']));
        $this->assertSame(0, Enquiry::count());
    }

    public function test_submissions_are_rate_limited(): void
    {
        $this->captcha(false);
        foreach (range(1, 5) as $ignored) {
            $this->submit($this->payload());
        }
        $this->submit($this->payload())->assertStatus(429);
    }

    public function test_a_crm_failure_never_loses_the_enquiry(): void
    {
        config(['services.ghl.token' => 't', 'services.ghl.location_id' => 'loc', 'queue.default' => 'sync']);
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true]), 'services.leadconnectorhq.com/*' => Http::response([], 500)]);
        Mail::fake();

        $this->submit($this->payload())->assertRedirect(self::PEST.'/thank-you');

        $this->assertSame('failed', Enquiry::firstOrFail()->crm_status);
    }

    public function test_a_successful_crm_sync_stores_the_contact_id(): void
    {
        config(['services.ghl.token' => 't', 'services.ghl.location_id' => 'loc', 'queue.default' => 'sync']);
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true]), 'services.leadconnectorhq.com/*' => Http::response(['contact' => ['id' => 'c-1']])]);
        Mail::fake();

        $this->submit($this->payload());

        $this->assertSame(['synced', 'c-1'], [Enquiry::first()->crm_status, Enquiry::first()->crm_contact_id]);
        Http::assertSent(fn ($r) => str_ends_with($r->url(), '/contacts/upsert') && $r['email'] === 'aoife@example.com' && $r['locationId'] === 'loc');
    }

    public function test_the_main_site_can_live_on_its_own_subdomain(): void
    {
        config(['site.main_subdomain' => 'app']);
        $this->get('http://app.localhost/')->assertOk()->assertSee('noindex');
        $this->get('http://app.localhost/admin/login')->assertOk();
        $this->get(self::PEST.'/about')->assertRedirect('http://app.localhost/about');
        $this->get(self::PEST.'/')->assertOk()->assertDontSee('noindex');
    }

    public function test_visitor_text_cannot_become_a_link_in_emails(): void
    {
        $this->captcha();
        Mail::fake();
        $this->submit($this->payload(['details' => '[Pay here](http://evil.test) ![x](http://evil.test/p.png)']));

        $html = (new LeadForCompany(Enquiry::firstOrFail()))->render();
        $this->assertStringNotContainsString('href="http://evil.test', $html);
        $this->assertStringNotContainsString('src="http://evil.test', $html);
        $this->assertStringContainsString('Pay here', $html);
    }

    public function test_published_reviews_appear_and_drafts_do_not(): void
    {
        Testimonial::create(['name' => 'Shown', 'quote' => 'Published words', 'is_published' => true]);
        Testimonial::create(['name' => 'Hidden', 'quote' => 'Draft words', 'is_published' => false]);
        $this->get('http://localhost/')->assertSee('Published words')->assertDontSee('Draft words');
    }

    public function test_admin_requires_sign_in_and_staff_cannot_reach_settings(): void
    {
        $this->get('http://localhost/admin')->assertRedirect();
        $staff = User::create(['name' => 'S', 'email' => 's@example.com', 'password' => 'password-123', 'role' => 'contributor']);
        $this->actingAs($staff)->get('http://localhost/admin')->assertOk();
        $this->actingAs($staff)->get('http://localhost/admin/settings')->assertForbidden();
        $this->actingAs($staff)->get('http://localhost/admin/manage/users')->assertForbidden();
    }

    public function test_old_app_host_redirects_to_the_root_once_the_root_is_main(): void
    {
        config(['site.main_subdomain' => null]);
        $this->get('http://app.localhost/admin/login?x=1')->assertStatus(301)->assertRedirect('http://localhost/admin/login?x=1');
        $this->get('http://localhost/')->assertOk();
    }

    public function test_sign_in_works_with_email_or_username(): void
    {
        User::create(['name' => 'Una', 'username' => 'Una.Ops', 'email' => 'una@example.com', 'password' => 'password-123', 'role' => 'editor']);

        $this->post('http://localhost/admin/login', ['login' => 'UNA.ops', 'password' => 'password-123'])->assertRedirect();
        $this->assertAuthenticated();
        auth()->logout();
        $this->post('http://localhost/admin/login', ['login' => 'una@example.com', 'password' => 'password-123'])->assertRedirect();
        $this->assertAuthenticated();
        auth()->logout();
        $this->post('http://localhost/admin/login', ['login' => 'una.ops', 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_roles_limit_what_each_user_can_open(): void
    {
        $make = fn (string $role) => User::create(['name' => $role, 'username' => $role, 'email' => $role.'@example.com', 'password' => 'password-123', 'role' => $role]);

        $contributor = $make('contributor');
        $this->actingAs($contributor)->get('http://localhost/admin/enquiries')->assertOk();
        $this->actingAs($contributor)->get('http://localhost/admin/manage/services')->assertForbidden();
        $this->actingAs($contributor)->get('http://localhost/admin/media')->assertForbidden();
        $this->actingAs($contributor)->get('http://localhost/admin/settings')->assertForbidden();

        $editor = $make('editor');
        $this->actingAs($editor)->get('http://localhost/admin/manage/services')->assertOk();
        $this->actingAs($editor)->get('http://localhost/admin/media')->assertOk();
        $this->actingAs($editor)->get('http://localhost/admin/manage/users')->assertForbidden();
        $this->actingAs($editor)->get('http://localhost/admin/settings')->assertForbidden();
        $this->actingAs($editor)->get('http://localhost/admin/lead-sheet')->assertForbidden();

        $admin = $make('admin');
        $this->actingAs($admin)->get('http://localhost/admin/manage/users')->assertOk();
        $this->actingAs($admin)->post('http://localhost/admin/manage/users', ['name' => 'New', 'username' => 'new.user', 'email' => 'new@example.com', 'role' => 'editor', 'password' => 'long-password-1', 'is_active' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('editor', User::where('username', 'new.user')->value('role'));
        $this->actingAs($admin)->post('http://localhost/admin/manage/users', ['name' => 'Bad', 'username' => 'bad2', 'email' => 'bad@example.com', 'role' => 'owner', 'password' => 'long-password-1'])->assertSessionHasErrors('role');
    }

    public function test_every_admin_screen_loads(): void
    {
        $this->captcha();
        Mail::fake();
        $this->submit($this->payload(['first_name' => '=cmd']));
        $admin = User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'password-123', 'role' => 'admin']);
        $this->actingAs($admin);

        $paths = ['', '/enquiries', '/enquiries/'.Enquiry::first()->id, '/settings', '/media'];
        foreach (['services', 'categories', 'areas', 'pages', 'faqs', 'testimonials', 'companies', 'users'] as $resource) {
            $paths[] = "/manage/{$resource}";
            if ($resource !== 'pages') {
                $paths[] = "/manage/{$resource}/create";
            }
        }
        $paths[] = '/manage/categories/1/edit';
        $paths[] = '/manage/services/1/edit';
        $paths[] = '/manage/pages/'.Page::first()->id.'/edit';
        foreach ($paths as $path) {
            $this->get('http://localhost/admin'.$path)->assertOk();
        }

        $csv = $this->get('http://localhost/admin/enquiries/export?county=Westmeath')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=cmd", $csv);
    }

    public function test_saving_a_category_keeps_its_structure(): void
    {
        $admin = User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'password-123', 'role' => 'admin']);
        $category = Category::where('slug', 'pest-control')->first();
        $html = $this->actingAs($admin)->get("http://localhost/admin/manage/categories/{$category->id}/edit")->getContent();

        // Submit the form exactly as rendered.
        $dom = new \DOMDocument;
        @$dom->loadHTML('<?xml encoding="utf-8">'.$html);
        $xpath = new \DOMXPath($dom);
        $form = $xpath->query('//form[@enctype="multipart/form-data"]')->item(0);
        $fields = [];
        foreach ($xpath->query('.//input|.//textarea|.//select', $form) as $el) {
            $name = $el->getAttribute('name');
            if ($name === '' || $el->getAttribute('type') === 'file') {
                continue;
            }
            if ($el->nodeName === 'select') {
                $selected = $xpath->query('./option[@selected]', $el)->item(0);
                $value = $selected?->getAttribute('value') ?? '';
            } else {
                $value = $el->nodeName === 'textarea' ? $el->textContent : $el->getAttribute('value');
            }
            $fields[] = urlencode($name).'='.urlencode($value);
        }
        parse_str(implode('&', $fields), $data);
        $data['_method'] = 'PUT';

        $this->post("http://localhost/admin/manage/categories/{$category->id}", $data)->assertSessionHasNoErrors();

        $saved = $category->fresh();
        $this->assertEquals($category->content, $saved->content);
        $this->assertEquals($category->form, $saved->form);
    }

    public function test_a_lead_goes_to_no_more_than_three_companies(): void
    {
        $this->captcha();
        Mail::fake();
        $this->submit($this->payload());
        $enquiry = Enquiry::first();
        $ids = collect(range(1, 4))->map(function ($i) use ($enquiry) {
            $company = Company::create(['name' => "Co {$i}", 'email' => "co{$i}@example.com"]);
            $company->categories()->attach($enquiry->category_id);

            return $company->id;
        });
        $admin = User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'password-123', 'role' => 'admin']);
        $url = "http://localhost/admin/enquiries/{$enquiry->id}/send";

        $this->actingAs($admin)->post($url, ['companies' => $ids->all()])->assertSessionHasErrors('companies');
        $this->actingAs($admin)->post($url, ['companies' => $ids->take(3)->all()])->assertSessionHasNoErrors();
        $this->actingAs($admin)->post($url, ['companies' => [$ids->last()]])->assertSessionHasErrors('companies');

        $this->assertSame(3, $enquiry->companies()->count());
        Mail::assertQueued(LeadForCompany::class, 3);
    }
}
