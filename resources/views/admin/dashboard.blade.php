<x-admin title="Dashboard">
    <x-slot:actions>
        <a class="btn-navy" href="{{ route('admin.enquiries.index', ['status' => 'new']) }}">Work new enquiries</a>
        <a class="btn-outline" href="{{ route('admin.enquiries.export') }}">Export CSV</a>
    </x-slot:actions>
    @foreach ($warnings as $warning)<p class="adm-alert is-warn">{{ $warning }}</p>@endforeach
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <div class="stat"><p>Total enquiries</p><p>{{ $total }}</p></div>
        <div class="stat is-pest"><p>Waiting for action</p><p>{{ $statuses['new'] ?? 0 }}</p></div>
        @foreach ($categories as [$name, $count])<div class="stat {{ str_contains(strtolower($name), 'drain') ? 'is-drain' : 'is-pest' }}"><p>{{ $name }}</p><p>{{ $count }}</p></div>@endforeach
    </div>
    <div class="mb-6 grid gap-4 lg:grid-cols-3">
        <div class="card lg:col-span-2"><h2 class="mb-3">Pipeline</h2>
            <ul class="grid gap-2 sm:grid-cols-2">@foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                <li><a class="flex items-center justify-between rounded-ui border border-line px-3 py-2.5 hover:bg-mist" href="{{ route('admin.enquiries.index', ['status' => $key]) }}"><span class="badge badge-{{ $key }}">{{ $label }}</span><strong class="text-navy">{{ $statuses[$key] ?? 0 }}</strong></a></li>
            @endforeach</ul>
        </div>
        <div class="card"><h2 class="mb-3">Quick actions</h2>
            <div class="grid gap-2">
                @if (auth()->user()->canEditContent())
                    <a class="btn-outline" href="{{ route('admin.resource.create', 'companies') }}">Add a partner company</a>
                    <a class="btn-outline" href="{{ route('admin.resource.create', 'services') }}">Add a service</a>
                @endif
                @if (auth()->user()->hasRole('admin'))<a class="btn-outline" href="{{ route('admin.lead-sheet.edit') }}">Google Sheet log</a>@endif
            </div>
        </div>
    </div>
    <div class="card"><div class="mb-3 flex items-center justify-between"><h2>Recent enquiries</h2><a class="text-sm font-semibold underline" href="{{ route('admin.enquiries.index') }}">View all</a></div>@include('admin.enquiries._table', ['enquiries' => $recent])</div>
</x-admin>
