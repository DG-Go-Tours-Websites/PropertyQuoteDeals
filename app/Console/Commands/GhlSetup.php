<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Services\GoHighLevel;
use Illuminate\Console\Command;

class GhlSetup extends Command
{
    protected $signature = 'ghl:setup';

    protected $description = 'Create the GoHighLevel contact custom fields used by the website';

    public function handle(GoHighLevel $ghl): int
    {
        if (! $ghl->configured()) {
            $this->warn('GoHighLevel is disabled: set GHL_API_TOKEN and GHL_LOCATION_ID in .env.');

            return self::FAILURE;
        }
        $path = '/locations/'.$ghl->locationId().'/customFields';
        $existing = collect($ghl->client()->get($path)->throw()->json('customFields', []))->pluck('id', 'name');

        $ids = [];
        foreach (GoHighLevel::FIELDS as $key => $name) {
            $ids[$key] = $existing[$name] ?? $ghl->client()
                ->post($path, ['name' => $name, 'dataType' => 'TEXT', 'model' => 'contact'])
                ->throw()->json('customField.id');
            $this->line("{$name}: {$ids[$key]}");
        }
        Setting::put('ghl_field_ids', json_encode($ids));
        $this->info('Field ids saved.');

        return self::SUCCESS;
    }
}
