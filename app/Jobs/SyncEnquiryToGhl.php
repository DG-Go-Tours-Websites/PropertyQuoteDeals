<?php

namespace App\Jobs;

use App\Models\Enquiry;
use App\Services\GoHighLevel;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;

class SyncEnquiryToGhl implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public int $enquiryId) {}

    public function handle(GoHighLevel $ghl): void
    {
        $enquiry = Enquiry::with('category')->find($this->enquiryId);
        if (! $enquiry || ! $ghl->configured()) {
            return;
        }

        try {
            $id = $ghl->sync($enquiry);
        } catch (\Throwable $e) {
            $enquiry->update(['crm_status' => 'failed', 'crm_error' => Str::limit($e->getMessage(), 490)]);
            throw $e;
        }
        $enquiry->update(['crm_status' => 'synced', 'crm_contact_id' => $id, 'crm_error' => null, 'crm_synced_at' => now()]);
    }
}
