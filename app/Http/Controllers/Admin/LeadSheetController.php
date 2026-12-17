<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\AppendEnquiryToSheet;
use App\Models\Category;
use App\Models\Enquiry;
use App\Services\LeadSheet;
use Illuminate\Http\Request;

class LeadSheetController extends Controller
{
    public function edit(LeadSheet $sheet)
    {
        return view('admin.lead-sheet', [
            'on' => $sheet->configured(),
            'url' => $sheet->url(),
            'counts' => Enquiry::selectRaw('sheet_status, count(*) as total')->groupBy('sheet_status')->pluck('total', 'sheet_status'),
            'lastError' => Enquiry::where('sheet_status', 'failed')->latest()->value('sheet_error'),
            'tabs' => Category::orderBy('sort')->pluck('name'),
        ]);
    }

    public function update(Request $request, LeadSheet $sheet)
    {
        $data = $request->validate([
            'url' => ['required', 'regex:#^https://script\.google\.com/macros/s/[A-Za-z0-9_-]+/exec$#'],
            'secret' => [$sheet->secret() ? 'nullable' : 'required', 'string', 'max:200'],
        ], ['url.regex' => 'Paste the web app address from Apps Script. It starts with https://script.google.com/macros/s/ and ends in /exec.'], ['url' => 'web app URL']);

        $sheet->save(trim($data['url']), isset($data['secret']) ? trim($data['secret']) : null);

        return back()->with('status', 'Saved. Now press "Send a test row" to check it works.');
    }

    public function test(LeadSheet $sheet)
    {
        if (! $sheet->configured()) {
            return back()->withErrors(['url' => 'Save the web app URL and secret first.']);
        }
        [$worked, $message] = $sheet->test();

        return $worked ? back()->with('status', $message) : back()->withErrors(['test' => $message]);
    }

    /** Sends leads the sheet does not have yet, up to 25 a press so the page cannot time out. */
    public function sync(Request $request, LeadSheet $sheet)
    {
        if (! $sheet->configured()) {
            return back()->withErrors(['url' => 'Save the web app URL and secret first.']);
        }
        $statuses = $request->boolean('past') ? ['pending', 'failed', 'disabled'] : ['pending', 'failed'];
        $sent = $failed = 0;
        foreach (Enquiry::whereIn('sheet_status', $statuses)->oldest()->limit(25)->get() as $enquiry) {
            $enquiry->update(['sheet_status' => 'pending']);
            (new AppendEnquiryToSheet($enquiry->id))->handle($sheet);
            $enquiry->refresh()->sheet_status === 'synced' ? $sent++ : $failed++;
        }
        $left = Enquiry::whereIn('sheet_status', $statuses)->count();
        $note = "Sent {$sent}".($failed ? ", {$failed} failed (see the error below)" : '').($left ? ". {$left} still to send: press the button again." : '.');

        return $failed ? back()->withErrors(['test' => $note]) : back()->with('status', $note);
    }

    public function disconnect(LeadSheet $sheet)
    {
        $sheet->disconnect();

        return back()->with('status', 'Disconnected. New enquiries are saved but not added to the sheet.');
    }
}
