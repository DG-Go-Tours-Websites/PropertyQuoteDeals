<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\GoHighLevel;
use App\Services\Images;
use App\Services\LeadSheet;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /** group => key => [label, type, rules, help] */
    public const FIELDS = [
        'Business' => [
            'brand_name' => ['Brand name', 'text', 'required|max:80'],
            'legal_name' => ['Legal company name', 'text', 'nullable|max:120'],
            'phone' => ['Public phone number', 'text', 'nullable|max:30', 'Shown with a click-to-call link. Leave blank to hide.'],
            'email' => ['Public email address', 'text', 'nullable|email'],
            'address' => ['Business address', 'textarea', 'nullable|max:300'],
            'response_time' => ['When will visitors hear back?', 'text', 'nullable|max:120', 'Shown under the send button, e.g. a full sentence about call-back time. Only write what companies really do.'],
            'availability_text' => ['Top bar message', 'text', 'nullable|max:120', 'Do not promise emergency or same-day service unless it is true.'],
            'notification_emails' => ['Send new enquiries to', 'text', ['nullable', 'regex:/^\s*[^@\s,]+@[^@\s,]+(\s*,\s*[^@\s,]+@[^@\s,]+)*\s*$/'], 'Separate several addresses with commas.'],
            'marketing_consent_text' => ['Optional marketing consent wording', 'textarea', 'nullable|max:400', 'Leave blank to show no marketing checkbox. Get the wording legally reviewed.'],
        ],
        'Home page and SEO' => [
            'home_h1' => ['Home heading', 'text', 'required|max:120'],
            'home_intro' => ['Home introduction', 'textarea', 'required|max:600'],
            'home_seo_title' => ['Home SEO title', 'text', 'nullable|max:70'],
            'home_seo_description' => ['Home SEO description', 'textarea', 'nullable|max:320'],
        ],
        'Optional page sections (each stays hidden until filled in)' => [
            'checks_text' => ['What you check before a company joins', 'textarea', 'nullable|max:600', 'One check per line. Only list checks that are really done.'],
            'coverage_areas' => ['Areas your companies cover', 'textarea', 'nullable|max:1000', 'One county or town per line.'],
            'about_name' => ['Who is behind the business', 'text', 'nullable|max:80', 'Name, and role if you like.'],
            'about_text' => ['A few lines about them', 'textarea', 'nullable|max:600', 'Shown only when a name is given too.'],
            'about_photo' => ['Their photo', 'image', 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'Optional. A real photo of that person.'],
        ],
        'Tracking' => [
            'gtm_id' => ['Google Tag Manager container ID', 'text', ['nullable', 'regex:/^GTM-[A-Z0-9]{4,12}$/'], 'Looks like GTM-XXXXXXX. GA4 and Google Ads tags are set up inside GTM.'],
            'google_ads_id' => ['Google Ads tag ID', 'text', ['nullable', 'regex:/^AW-\d{8,12}$/'], 'Looks like AW-123456789. The site loads Google\'s tag itself, on every page, and respects the cookie choice. Do not also add this tag in Tag Manager or conversions will count twice.'],
            'google_ads_conversion' => ['Google Ads lead conversion', 'text', ['nullable', 'regex:/^AW-\d{8,12}\/[A-Za-z0-9_-]{8,40}$/'], 'The "send_to" value from the conversion event snippet, e.g. AW-123456789/AbCdEfGhIj. Sent once when a lead reaches the thank-you page.'],
            'google_ads_value' => ['Conversion value (EUR)', 'text', ['nullable', 'numeric', 'min:0', 'max:100000'], 'What each lead is worth in Google Ads. Leave blank to send no value.'],
            'meta_pixel_id' => ['Meta Pixel ID', 'text', ['nullable', 'regex:/^\d{10,20}$/'], 'Digits only. The site loads the pixel itself, after the visitor accepts cookies, and sends PageView and Lead. Do not also add a Meta Pixel tag in GTM or every event will count twice.'],
        ],
    ];

    /** slug => [menu label, icon, FIELDS group (null = no form)] */
    public const SECTIONS = [
        'business' => ['Business details', 'store', 'Business'],
        'home-seo' => ['Home page and SEO', 'search', 'Home page and SEO'],
        'sections' => ['Page sections', 'layout', 'Optional page sections (each stays hidden until filled in)'],
        'tracking' => ['Tracking', 'chart', 'Tracking'],
        'integrations' => ['Integrations', 'plug', null],
    ];

    public function edit(GoHighLevel $ghl, string $section = 'business')
    {
        abort_unless(isset(self::SECTIONS[$section]), 404);
        $group = self::SECTIONS[$section][2];

        return view('admin.settings', [
            'section' => $section,
            'groups' => $group ? [$group => self::FIELDS[$group]] : [],
            'crmEnabled' => $ghl->configured(),
            'sheetOn' => app(LeadSheet::class)->configured(),
        ]);
    }

    public function update(Request $request)
    {
        $section = $request->input('section');
        $group = self::SECTIONS[$section][0 + 2] ?? null;
        $fields = $group ? self::FIELDS[$group] : array_merge(...array_values(self::FIELDS));
        $data = $request->validate(array_map(fn ($f) => $f[2], $fields), [], array_map(fn ($f) => strtolower($f[0]), $fields));
        foreach ($fields as $key => $field) {
            if ($field[1] === 'image') {
                $old = Setting::get($key);
                if ($old && ($request->hasFile($key) || $request->boolean($key.'_remove'))) {
                    app(Images::class)->delete($old);
                }
                if ($request->hasFile($key)) {
                    Setting::put($key, app(Images::class)->store($request->file($key)));
                } elseif ($request->boolean($key.'_remove')) {
                    Setting::put($key, null);
                }
            } elseif (array_key_exists($key, $data)) {
                Setting::put($key, $data[$key]);
            }
        }

        return back()->with('status', 'Settings saved.');
    }
}
