<?php

namespace App\Console\Commands;

use App\Services\GoHighLevel;
use Illuminate\Console\Command;

class GhlTest extends Command
{
    protected $signature = 'ghl:test';

    protected $description = 'Check the GoHighLevel credentials';

    public function handle(GoHighLevel $ghl): int
    {
        if (! $ghl->configured()) {
            $this->warn('GoHighLevel is disabled: set GHL_API_TOKEN and GHL_LOCATION_ID in .env.');

            return self::FAILURE;
        }
        $response = $ghl->client()->get('/locations/'.$ghl->locationId());
        if ($response->failed()) {
            $this->error('Connection failed with HTTP '.$response->status().'.');

            return self::FAILURE;
        }
        $this->info('Connected to location: '.$response->json('location.name', $ghl->locationId()));

        return self::SUCCESS;
    }
}
