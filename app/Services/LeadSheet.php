<?php

namespace App\Services;

use App\Models\Enquiry;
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

    public function configured(): bool
    {
        return filled(config('services.lead_sheet.url')) && filled(config('services.lead_sheet.secret'));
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
        $response = Http::asJson()->timeout(20)->post(config('services.lead_sheet.url'), [
            'secret' => config('services.lead_sheet.secret'),
            'tab' => $this->tab($enquiry),
            'columns' => self::COLUMNS,
            'row' => $this->row($enquiry),
        ])->throw();

        if ($response->json('ok') !== true) {
            throw new \RuntimeException('Sheet script said: '.substr((string) ($response->json('error') ?? $response->body()), 0, 200));
        }
    }
}
