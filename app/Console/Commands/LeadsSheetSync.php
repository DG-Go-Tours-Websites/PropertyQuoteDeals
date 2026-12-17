<?php

namespace App\Console\Commands;

use App\Jobs\AppendEnquiryToSheet;
use App\Models\Enquiry;
use App\Services\LeadSheet;
use Illuminate\Console\Command;

class LeadsSheetSync extends Command
{
    protected $signature = 'leads:sheet-sync {--all : Also send enquiries from before the sheet was connected}';

    protected $description = 'Send enquiries that are not in the backup Google Sheet yet (safe to repeat: the sheet skips references it has)';

    public function handle(LeadSheet $sheet): int
    {
        if (! $sheet->configured()) {
            $this->warn('The backup sheet is off: set LEAD_SHEET_URL and LEAD_SHEET_SECRET in .env.');

            return self::FAILURE;
        }
        $query = Enquiry::query()->where('sheet_status', '!=', 'synced')->oldest();
        if (! $this->option('all')) {
            $query->whereIn('sheet_status', ['pending', 'failed']);
        }

        $sent = $failed = 0;
        foreach ($query->lazy() as $enquiry) {
            $enquiry->update(['sheet_status' => 'pending']);
            (new AppendEnquiryToSheet($enquiry->id))->handle($sheet);
            $enquiry->refresh()->sheet_status === 'synced' ? $sent++ : $failed++;
        }
        $this->info("Sent {$sent}, failed {$failed}.");

        return $failed ? self::FAILURE : self::SUCCESS;
    }
}
