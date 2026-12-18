<x-admin :title="$enquiry->full_name">
    <p class="-mt-4 mb-5 flex flex-wrap items-center gap-2 text-sm text-muted"><a class="font-semibold underline" href="{{ route('admin.enquiries.index') }}">← Enquiries</a><span>{{ $enquiry->reference }}</span><span class="badge badge-{{ $enquiry->status }}">{{ \App\Models\Enquiry::STATUSES[$enquiry->status] ?? $enquiry->status }}</span></p>
    @php
        $rows = ['Received' => $enquiry->created_at->timezone('Europe/Dublin')->format('d M Y H:i'), 'Service' => $enquiry->category->name, 'Service page' => $enquiry->service?->name,
            'Problem' => $enquiry->problem, 'Property type' => $enquiry->property_type, 'Urgency' => $enquiry->urgency,
            'Location' => implode(', ', array_filter([$enquiry->town, $enquiry->county, $enquiry->eircode])),
            'Name' => $enquiry->full_name, 'Phone' => $enquiry->phone, 'Email' => $enquiry->email, 'Best time' => $enquiry->best_time, 'Notes from customer' => $enquiry->details];
        foreach ($enquiry->category->form['questions'] ?? [] as $q) { $rows[$q['label']] = $enquiry->answers[$q['key']] ?? null; }
        $consent = ['Agreed to share with companies' => $enquiry->consent ? 'Yes' : 'No', 'Wording' => $enquiry->consent_text, 'Version' => $enquiry->consent_version,
            'Marketing consent' => $enquiry->marketing_consent ? 'Yes' : 'No', 'Marketing wording' => $enquiry->marketing_consent_text,
            'Time (UTC)' => $enquiry->consented_at, 'IP address' => $enquiry->ip, 'Browser' => $enquiry->user_agent, 'Page' => $enquiry->page_url];
    @endphp
    <div class="grid gap-4 xl:grid-cols-3">
        <div class="space-y-4 xl:col-span-2">
            @foreach (['Request' => $rows, 'Consent evidence' => $consent, 'First visit' => $enquiry->first_touch ?? [], 'Latest visit' => $enquiry->last_touch ?? []] as $heading => $list)
                <div class="card"><h2 class="mb-3">{{ $heading }}</h2>
                    <dl class="grid gap-x-4 gap-y-2 text-sm sm:grid-cols-[12rem_1fr]">
                        @forelse (array_filter($list) as $label => $value)<dt class="font-semibold">{{ $label }}</dt><dd class="break-words">{{ $value }}</dd>@empty<dd class="text-muted">Nothing recorded.</dd>@endforelse
                    </dl>
                </div>
            @endforeach
            @if ($enquiry->files->isNotEmpty())
                <div class="card"><h2 class="mb-3">Photos</h2><ul class="text-sm">@foreach ($enquiry->files as $file)<li><a class="underline" href="{{ route('admin.enquiries.file', [$enquiry, $file]) }}">{{ $file->name }}</a></li>@endforeach</ul></div>
            @endif
        </div>
        <div class="space-y-4">
            <form method="post" action="{{ route('admin.enquiries.update', $enquiry) }}" class="card">@csrf @method('PUT')
                <label class="label" for="status">Status</label>
                <select class="input mb-3" id="status" name="status">@foreach (\App\Models\Enquiry::STATUSES as $key => $label)<option value="{{ $key }}" @selected($enquiry->status === $key)>{{ $label }}</option>@endforeach</select>
                <button class="btn-navy">Update status</button>
            </form>
            <div class="card"><h2 class="mb-3">Send to companies ({{ $enquiry->companies->count() }}/3)</h2>
                <ul class="mb-3 text-sm">@foreach ($enquiry->companies as $c)<li>{{ $c->name }}: sent {{ \Illuminate\Support\Carbon::parse($c->pivot->sent_at)->timezone('Europe/Dublin')->format('d M H:i') }}</li>@endforeach</ul>
                @if ($enquiry->companies->count() < 3)
                    @if ($available->isEmpty())
                        <p class="text-sm text-muted">No other active company offers this service.@if (auth()->user()->canEditContent()) <a class="underline" href="{{ route('admin.resource.create', 'companies') }}">Add one</a>.@endif</p>
                    @else
                        <form method="post" action="{{ route('admin.enquiries.send', $enquiry) }}" onsubmit="return confirm('Email this customer\'s details to the selected companies?')">@csrf
                            @foreach ($available as $c)<label class="mb-2 flex gap-2 text-sm"><input type="checkbox" name="companies[]" value="{{ $c->id }}"> <span>{{ $c->name }} <span class="text-muted">{{ $c->counties }}</span></span></label>@endforeach
                            <button class="btn-navy mt-2">Email the lead</button>
                        </form>
                    @endif
                @endif
            </div>
            <div class="card"><h2 class="mb-3">CRM</h2>
                <p class="text-sm">Status: <strong>{{ $enquiry->crm_status }}</strong>@if ($enquiry->crm_contact_id)<br>Contact: {{ $enquiry->crm_contact_id }}@endif</p>
                @if ($enquiry->crm_error)<p class="error">{{ $enquiry->crm_error }}</p>@endif
                @if ($crmEnabled && $enquiry->crm_status !== 'synced')<form method="post" action="{{ route('admin.enquiries.retry', $enquiry) }}" class="mt-3">@csrf<button class="btn-outline">Retry sync</button></form>@endif
            </div>
            <div class="card"><h2 class="mb-3">Internal notes</h2>
                <form method="post" action="{{ route('admin.enquiries.note', $enquiry) }}" class="mb-4">@csrf<textarea class="input mb-2" name="body" rows="3" required aria-label="New note"></textarea><button class="btn-outline">Add note</button></form>
                @foreach ($enquiry->notes as $note)<div class="mb-3 border-t border-line pt-2 text-sm"><p class="whitespace-pre-line">{{ $note->body }}</p><p class="text-muted">{{ $note->user?->name }}, {{ $note->created_at->diffForHumans() }}</p></div>@endforeach
            </div>
            @if (auth()->user()->hasRole('admin'))
                <form method="post" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Permanently delete this enquiry and its photos?')">@csrf @method('DELETE')<button class="btn-outline !text-danger">Delete enquiry</button></form>
            @endif
        </div>
    </div>
</x-admin>
