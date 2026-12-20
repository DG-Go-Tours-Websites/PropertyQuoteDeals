<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnquiryRequest;
use App\Jobs\AppendEnquiryToSheet;
use App\Jobs\SyncEnquiryToGhl;
use App\Mail\EnquiryReceived;
use App\Mail\NewEnquiry;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Services\GoHighLevel;
use App\Services\LeadSheet;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EnquiryController extends Controller
{
    private const ATTRIBUTION_KEYS = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'gbraid', 'wbraid', 'fbclid', 'msclkid', 'referrer', 'landing_page', 'at'];

    public function store(EnquiryRequest $request)
    {
        // Honeypot: people never see this field. Bots get the normal page and nothing is saved.
        if (filled($request->input('website'))) {
            return redirect()->route('thank-you');
        }

        $category = $request->category();
        $data = $request->validated();
        $marketingText = Setting::get('marketing_consent_text');

        $enquiry = DB::transaction(function () use ($request, $category, $data, $marketingText) {
            $enquiry = Enquiry::create([
                'reference' => 'PQD-'.strtoupper(Str::random(8)),
                'category_id' => $category->id,
                'service_id' => $data['service_id'] ?? null,
                'answers' => array_filter($data['answers'] ?? []),
                'consent' => true,
                'consent_text' => $category->form['consent'],
                'consent_version' => config('site.consent_version'),
                'marketing_consent' => $marketingText && $request->boolean('marketing_consent'),
                'marketing_consent_text' => $marketingText,
                'consented_at' => now(),
                'ip' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 990, ''),
                'page_url' => $data['page_url'] ?? url()->previous(),
                'first_touch' => $this->attribution($data['attr_first'] ?? null),
                'last_touch' => $this->attribution($data['attr_last'] ?? null),
                'crm_status' => app(GoHighLevel::class)->configured() ? 'pending' : 'disabled',
                'sheet_status' => app(LeadSheet::class)->configured() ? 'pending' : 'disabled',
            ] + collect($data)->only(['problem', 'property_type', 'urgency', 'county', 'town', 'eircode', 'details', 'first_name', 'last_name', 'phone', 'email', 'best_time'])->all());

            foreach ($request->file('photos', []) as $photo) {
                $enquiry->files()->create([
                    'path' => $photo->store('enquiries/'.$enquiry->id, 'local'),
                    'name' => Str::limit($photo->getClientOriginalName(), 200, ''),
                ]);
            }

            return $enquiry;
        });

        // The enquiry is saved. Nothing below may stop the customer reaching the thank-you page.
        $recipients = array_filter(array_map('trim', explode(',', (string) Setting::get('notification_emails'))));
        if ($recipients) {
            rescue(fn () => Mail::to($recipients)->queue(new NewEnquiry($enquiry)));
        } else {
            Log::warning("No notification email set; enquiry {$enquiry->reference} is only visible in the admin.");
        }
        if ($enquiry->email) {
            rescue(fn () => Mail::to($enquiry->email)->queue(new EnquiryReceived($enquiry)));
        }
        if ($enquiry->crm_status === 'pending') {
            // Sent right after the page is shown, so it works with no queue worker. A failure is kept on the lead and can be retried in the admin.
            app()->terminating(fn () => rescue(fn () => SyncEnquiryToGhl::dispatchSync($enquiry->id)));
        }

        // Backup log: written after the page is sent, so it works with no queue worker and never slows the visitor.
        if ($enquiry->sheet_status === 'pending') {
            rescue(function () use ($enquiry) {
                AppendEnquiryToSheet::dispatchAfterResponse($enquiry->id);
            });
        }

        // Flashed once, so refreshing the thank-you page cannot fire the conversion again.
        return redirect()->route('thank-you')->with('lead', ['service' => $category->slug, 'reference' => $enquiry->reference]);
    }

    public function thankYou()
    {
        return response()->view('site.thank-you', ['lead' => session('lead')])
            ->header('Cache-Control', 'no-store, private');
    }

    private function attribution(?string $json): ?array
    {
        $values = json_decode((string) $json, true);
        if (! is_array($values)) {
            return null;
        }

        return collect($values)->only(self::ATTRIBUTION_KEYS)
            ->filter(fn ($v) => is_string($v) && $v !== '')
            ->map(fn ($v) => Str::limit(strip_tags($v), 500, ''))
            ->all() ?: null;
    }
}
