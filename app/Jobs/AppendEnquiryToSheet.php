<?php

namespace App\Jobs;

use App\Models\Enquiry;
use App\Services\LeadSheet;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Str;

/** Dispatched with dispatchAfterResponse(): it runs right after the visitor's page is sent, so it needs no queue worker. */
class AppendEnquiryToSheet
{
    use Dispatchable;

    public function __construct(public int $enquiryId) {}

    public function handle(LeadSheet $sheet): void
    {
        $enquiry = Enquiry::with('category')->find($this->enquiryId);
        if (! $enquiry || ! $sheet->configured() || $enquiry->sheet_status === 'synced') {
            return;
        }

        try {
            $sheet->append($enquiry);
        } catch (\Throwable $e) {
            $enquiry->update(['sheet_status' => 'failed', 'sheet_error' => Str::limit($e->getMessage(), 490, '')]);

            return;
        }
        $enquiry->update(['sheet_status' => 'synced', 'sheet_error' => null, 'sheet_synced_at' => now()]);
    }
}
