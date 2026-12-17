<?php

namespace App\Services;

use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

/** GoHighLevel API v2. Switched off unless both credentials are in .env. */
class GoHighLevel
{
    /** Custom fields created by "php artisan ghl:setup". */
    public const FIELDS = [
        'service' => 'PQD Service', 'problem' => 'PQD Problem', 'property_type' => 'PQD Property Type', 'urgency' => 'PQD Urgency',
        'location' => 'PQD Location', 'details' => 'PQD Details', 'reference' => 'PQD Reference', 'utm_source' => 'PQD UTM Source',
        'utm_medium' => 'PQD UTM Medium', 'utm_campaign' => 'PQD UTM Campaign', 'utm_term' => 'PQD UTM Term', 'click_id' => 'PQD Ad Click ID',
    ];

    public function configured(): bool
    {
        return filled(config('services.ghl.token')) && filled(config('services.ghl.location_id'));
    }

    public function client(): PendingRequest
    {
        return Http::baseUrl(config('services.ghl.base_url'))
            ->withToken(config('services.ghl.token'))
            ->withHeaders(['Version' => '2021-07-28'])
            ->acceptJson()->timeout(15);
    }

    public function locationId(): string
    {
        return (string) config('services.ghl.location_id');
    }

    /** Create or update the contact (matched on email) and return its id. */
    public function sync(Enquiry $enquiry): string
    {
        $touch = $enquiry->last_touch ?? $enquiry->first_touch ?? [];
        $values = [
            'service' => $enquiry->category->name,
            'problem' => $enquiry->problem,
            'property_type' => $enquiry->property_type,
            'urgency' => $enquiry->urgency,
            'location' => implode(', ', array_filter([$enquiry->town, $enquiry->county, $enquiry->eircode])),
            'details' => $enquiry->details,
            'reference' => $enquiry->reference,
            'utm_source' => $touch['utm_source'] ?? null,
            'utm_medium' => $touch['utm_medium'] ?? null,
            'utm_campaign' => $touch['utm_campaign'] ?? null,
            'utm_term' => $touch['utm_term'] ?? null,
            'click_id' => $touch['gclid'] ?? $touch['gbraid'] ?? $touch['wbraid'] ?? null,
        ];
        $ids = json_decode((string) Setting::get('ghl_field_ids'), true) ?: [];
        $custom = [];
        foreach ($values as $key => $value) {
            if (isset($ids[$key]) && filled($value)) {
                $custom[] = ['id' => $ids[$key], 'field_value' => (string) $value];
            }
        }

        $payload = [
            'locationId' => $this->locationId(),
            'firstName' => $enquiry->first_name,
            ...array_filter(['lastName' => $enquiry->last_name]),
            ...array_filter(['email' => $enquiry->email]),
            'phone' => $enquiry->phone,
            'source' => 'Property Quote Deals website',
            'tags' => ['website-enquiry', $enquiry->category->slug],
        ];
        if ($custom) {
            $payload['customFields'] = $custom;
        }

        $id = $this->client()->post('/contacts/upsert', $payload)->throw()->json('contact.id');
        if (! $id) {
            throw new \RuntimeException('GoHighLevel returned no contact id.');
        }

        return $id;
    }
}
