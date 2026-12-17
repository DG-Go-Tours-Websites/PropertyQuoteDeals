<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SyncEnquiryToGhl;
use App\Mail\LeadForCompany;
use App\Models\Category;
use App\Models\Company;
use App\Models\Enquiry;
use App\Models\EnquiryFile;
use App\Services\GoHighLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.enquiries.index', [
            'enquiries' => $this->filtered($request)->paginate(25)->withQueryString(),
            'categories' => Category::orderBy('sort')->pluck('name', 'id'),
            'counties' => Enquiry::whereNotNull('county')->distinct()->orderBy('county')->pluck('county'),
        ]);
    }

    public function export(Request $request)
    {
        $columns = ['reference', 'created_at', 'status', 'service', 'problem', 'property_type', 'urgency', 'county', 'town', 'eircode', 'first_name', 'last_name', 'phone', 'email', 'best_time', 'details', 'consent_version', 'consented_at', 'marketing_consent', 'page_url', 'utm_source', 'utm_medium', 'utm_campaign', 'gclid'];
        $query = $this->filtered($request);

        return response()->streamDownload(function () use ($query, $columns) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $columns, escape: '');
            foreach ($query->lazy() as $e) {
                $touch = $e->last_touch ?? [];
                fputcsv($out, array_map(function ($column) use ($e, $touch) {
                    $value = (string) match (true) {
                        $column === 'service' => $e->category->name,
                        str_starts_with($column, 'utm_') || $column === 'gclid' => $touch[$column] ?? '',
                        default => $e->{$column},
                    };

                    // Stop spreadsheets treating visitor text as a formula.
                    return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
                }, $columns), escape: '');
            }
            fclose($out);
        }, 'enquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function show(Enquiry $enquiry)
    {
        return view('admin.enquiries.show', [
            'enquiry' => $enquiry->load('category', 'service', 'files', 'notes.user', 'companies'),
            'available' => Company::where('is_active', true)
                ->whereHas('categories', fn ($q) => $q->whereKey($enquiry->category_id))
                ->whereNotIn('id', $enquiry->companies->pluck('id'))->orderBy('name')->get(),
            'crmEnabled' => app(GoHighLevel::class)->configured(),
        ]);
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $enquiry->update($request->validate(['status' => ['required', Rule::in(array_keys(Enquiry::STATUSES))]]));

        return back()->with('status', 'Status updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        Storage::disk('local')->deleteDirectory('enquiries/'.$enquiry->id);
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Enquiry and its files deleted.');
    }

    public function note(Request $request, Enquiry $enquiry)
    {
        $data = $request->validate(['body' => 'required|string|max:3000']);
        $enquiry->notes()->create($data + ['user_id' => $request->user()->id]);

        return back()->with('status', 'Note added.');
    }

    /** Email the lead to the chosen companies, never more than 3 in total. */
    public function send(Request $request, Enquiry $enquiry)
    {
        $left = max(0, 3 - $enquiry->companies()->count());
        $request->validate(['companies' => "required|array|max:{$left}"], ['companies.max' => "This enquiry can go to {$left} more companies."]);

        $companies = Company::where('is_active', true)
            ->whereHas('categories', fn ($q) => $q->whereKey($enquiry->category_id))
            ->whereKey($request->input('companies'))
            ->whereNotIn('id', $enquiry->companies()->pluck('companies.id'))->get();

        foreach ($companies as $company) {
            Mail::to($company->email)->queue(new LeadForCompany($enquiry));
            $enquiry->companies()->attach($company->id, ['sent_at' => now(), 'sent_by' => $request->user()->id]);
        }

        return back()->with('status', 'Lead queued for '.$companies->count().' companies.');
    }

    public function retry(Enquiry $enquiry, GoHighLevel $ghl)
    {
        if (! $ghl->configured()) {
            return back()->withErrors('GoHighLevel is not configured.');
        }
        $enquiry->update(['crm_status' => 'pending', 'crm_error' => null]);
        // A block body, so the job is dispatched inside rescue() and not after it returns.
        rescue(function () use ($enquiry) {
            SyncEnquiryToGhl::dispatch($enquiry->id);
        });

        return back()->with('status', 'CRM sync queued.');
    }

    public function file(Enquiry $enquiry, EnquiryFile $file)
    {
        abort_unless($file->enquiry_id === $enquiry->id, 404);

        return Storage::disk('local')->download($file->path, $file->name);
    }

    private function filtered(Request $request)
    {
        return Enquiry::with('category')->latest()
            ->when($request->query('q'), fn ($query, $q) => $query->where(fn ($w) => $w
                ->whereAny(['reference', 'first_name', 'last_name', 'email', 'phone', 'town', 'eircode'], 'like', '%'.addcslashes($q, '%_\\').'%')))
            ->when($request->query('category'), fn ($q, $v) => $q->where('category_id', $v))
            ->when($request->query('county'), fn ($q, $v) => $q->where('county', $v))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->date('from'), fn ($q, $v) => $q->where('created_at', '>=', $v->startOfDay()))
            ->when($request->date('to'), fn ($q, $v) => $q->where('created_at', '<=', $v->endOfDay()));
    }
}
