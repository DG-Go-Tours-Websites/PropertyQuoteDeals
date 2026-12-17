<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;

/**
 * Backup lead log in a Google Sheet, through an Apps Script web app (docs/reference/LEAD_SHEET.md).
 * It does not depend on GoHighLevel or on the queue worker. The script ignores a reference it has already
 * written, so sending the same enquiry twice is safe. Off unless both values are in .env.
 */
class LeadSheet
{
    /** Column order. The Apps Script writes the header row from these keys. */
    public const COLUMNS = [
        'reference', 'received', 'service', 'status', 'first_name', 'last_name', 'phone', 'email', 'best_time',
        'problem', 'property_type', 'urgency', 'answers', 'details', 'photos', 'service_page',
        'county', 'town', 'eircode',
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'click_id', 'fbclid', 'referrer', 'landing_page', 'page_url',
        'first_utm_source', 'first_utm_medium', 'first_utm_campaign', 'first_click_id', 'first_fbclid', 'first_referrer', 'first_landing_page',
        'crm_status', 'marketing_consent', 'consent_version', 'consented_at', 'ip', 'user_agent',
    ];

    /** Saved on the admin "Google Sheet log" page, or LEAD_SHEET_URL in .env. */
    public function url(): ?string
    {
        return Setting::get('lead_sheet_url') ?: config('services.lead_sheet.url');
    }

    /** Kept encrypted in the settings table and never shown again. */
    public function secret(): ?string
    {
        if ($stored = Setting::get('lead_sheet_secret')) {
            try {
                return Crypt::decryptString($stored);
            } catch (\Throwable) {
                return null;
            }
        }

        return config('services.lead_sheet.secret');
    }

    public function configured(): bool
    {
        return filled($this->url()) && filled($this->secret());
    }

    public function save(string $url, ?string $secret): void
    {
        Setting::put('lead_sheet_url', $url);
        if (filled($secret)) {
            Setting::put('lead_sheet_secret', Crypt::encryptString($secret));
        }
    }

    public function disconnect(): void
    {
        Setting::put('lead_sheet_url', null);
        Setting::put('lead_sheet_secret', null);
    }

    /** Adds one labelled row to a "Connection test" tab. Returns [worked, plain-English message]. */
    public function test(): array
    {
        try {
            $response = Http::asJson()->timeout(20)->post($this->url(), [
                'secret' => $this->secret(),
                'tab' => 'Connection test',
                'columns' => ['reference', 'sent', 'message'],
                'row' => ['reference' => 'TEST-'.now()->format('YmdHis'), 'sent' => now()->timezone('Europe/Dublin')->format('Y-m-d H:i:s'), 'message' => 'Test row from the Property Quote Deals admin. Safe to delete.'],
            ]);
        } catch (\Throwable $e) {
            return [false, 'Could not reach that address: '.substr($e->getMessage(), 0, 160)];
        }

        if ($response->json('ok') === true) {
            return [true, 'It worked. A row was added to the "Connection test" tab of your sheet.'];
        }
        if (is_array($response->json())) {
            $error = (string) $response->json('error');

            return [false, str_contains($error, 'bad secret') ? 'The secret does not match the one in the script. Check both for extra spaces.' : 'The script answered with an error: '.substr($error, 0, 200)];
        }

        return [false, 'That address did not answer like the script (HTTP '.$response->status().'). Check the web app is deployed with "Who has access" set to Anyone, and that the address ends in /exec. After editing the script, create a new version under Manage deployments.'];
    }

    /** The tab a lead goes to: one per service, so pest control and drain cleaning stay apart. */
    public function tab(Enquiry $enquiry): string
    {
        return $enquiry->category->name;
    }

    public function row(Enquiry $enquiry): array
    {
        $last = $enquiry->last_touch ?? [];
        $first = $enquiry->first_touch ?? [];
        $labels = collect($enquiry->category->form['questions'] ?? [])->pluck('label', 'key');
        $answers = collect($enquiry->answers ?? [])
            ->map(fn ($value, $key) => ($labels[$key] ?? $key).': '.(is_array($value) ? implode(', ', $value) : $value))
            ->implode(' | ');
        $click = fn (array $touch) => $touch['gclid'] ?? $touch['gbraid'] ?? $touch['wbraid'] ?? $touch['msclkid'] ?? null;

        $values = [
            'reference' => $enquiry->reference,
            'received' => $enquiry->created_at?->timezone('Europe/Dublin')->format('Y-m-d H:i:s'),
            'service' => $enquiry->category->name,
            'status' => $enquiry->status,
            'first_name' => $enquiry->first_name,
            'last_name' => $enquiry->last_name,
            'phone' => $enquiry->phone,
            'email' => $enquiry->email,
            'best_time' => $enquiry->best_time,
            'problem' => $enquiry->problem,
            'property_type' => $enquiry->property_type,
            'urgency' => $enquiry->urgency,
            'answers' => $answers,
            'details' => $enquiry->details,
            'photos' => $enquiry->files()->count() ?: '',
            'service_page' => $enquiry->service?->name,
            'county' => $enquiry->county,
            'town' => $enquiry->town,
            'eircode' => $enquiry->eircode,
            'utm_source' => $last['utm_source'] ?? null,
            'utm_medium' => $last['utm_medium'] ?? null,
            'utm_campaign' => $last['utm_campaign'] ?? null,
            'utm_term' => $last['utm_term'] ?? null,
            'utm_content' => $last['utm_content'] ?? null,
            'click_id' => $click($last),
            'fbclid' => $last['fbclid'] ?? null,
            'referrer' => $last['referrer'] ?? null,
            'landing_page' => $last['landing_page'] ?? null,
            'page_url' => $enquiry->page_url,
            'first_utm_source' => $first['utm_source'] ?? null,
            'first_utm_medium' => $first['utm_medium'] ?? null,
            'first_utm_campaign' => $first['utm_campaign'] ?? null,
            'first_click_id' => $click($first),
            'first_fbclid' => $first['fbclid'] ?? null,
            'first_referrer' => $first['referrer'] ?? null,
            'first_landing_page' => $first['landing_page'] ?? null,
            'crm_status' => $enquiry->crm_status,
            'marketing_consent' => $enquiry->marketing_consent ? 'yes' : 'no',
            'consent_version' => $enquiry->consent_version,
            'consented_at' => $enquiry->consented_at?->timezone('Europe/Dublin')->format('Y-m-d H:i:s'),
            'ip' => $enquiry->ip,
            'user_agent' => $enquiry->user_agent,
        ];

        // Plain strings. The Apps Script writes them as text, so "+353..." or "=1+1" never becomes a number or formula.
        return array_map(fn ($value) => (string) $value, $values);
    }

    /** Throws on failure. */
    public function append(Enquiry $enquiry): void
    {
        $response = Http::asJson()->timeout(20)->post($this->url(), [
            'secret' => $this->secret(),
            'tab' => $this->tab($enquiry),
            'columns' => self::COLUMNS,
            'row' => $this->row($enquiry),
        ])->throw();

        if ($response->json('ok') !== true) {
            throw new \RuntimeException('Sheet script said: '.substr((string) ($response->json('error') ?? $response->body()), 0, 200));
        }
    }
}
