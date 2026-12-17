<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $warnings = array_filter([
            Setting::get('notification_emails') ? null : 'No notification email is set, so nobody is emailed about new enquiries. Add one in Settings.',
            str_starts_with((string) config('site.recaptcha.site_key'), '6LeIxAcTAAAAAJ') ? 'reCAPTCHA is using Google test keys, which let every visitor through.' : null,
            Setting::get('gtm_id') ? null : 'No Google Tag Manager ID is set, so conversions are not tracked.',
            ($failed = Enquiry::where('crm_status', 'failed')->count()) ? "{$failed} enquiries failed to sync to the CRM." : null,
            ($sheet = Enquiry::where('sheet_status', 'failed')->count()) ? "{$sheet} enquiries are not in the backup Google Sheet. Run: php artisan leads:sheet-sync" : null,
            ($jobs = DB::table('failed_jobs')->count()) ? "{$jobs} background jobs (email or CRM) have failed." : null,
            DB::table('jobs')->where('created_at', '<', now()->subMinutes(10)->timestamp)->exists() ? 'Emails are waiting to be sent. Check that the queue worker is running.' : null,
        ]);

        return view('admin.dashboard', [
            'warnings' => $warnings,
            'total' => Enquiry::count(),
            'statuses' => Enquiry::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'categories' => Category::orderBy('sort')->get()->map(fn ($c) => [$c->name, Enquiry::where('category_id', $c->id)->count()]),
            'recent' => Enquiry::with('category')->latest()->limit(10)->get(),
        ]);
    }
}
