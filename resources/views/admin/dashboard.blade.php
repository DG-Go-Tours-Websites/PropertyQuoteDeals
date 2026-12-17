<x-admin title="Dashboard">
    @foreach ($warnings as $warning)<p class="mb-3 rounded-ui border border-navy bg-pest/40 p-3 text-sm">{{ $warning }}</p>@endforeach
    <div class="mb-6 grid gap-3 grid-cols-2 lg:grid-cols-4">
        <div class="card"><p class="text-sm text-muted">Total enquiries</p><p class="text-3xl font-semibold text-navy">{{ $total }}</p></div>
        <div class="card"><p class="text-sm text-muted">New</p><p class="text-3xl font-semibold text-navy">{{ $statuses['new'] ?? 0 }}</p></div>
        @foreach ($categories as [$name, $count])<div class="card"><p class="text-sm text-muted">{{ $name }}</p><p class="text-3xl font-semibold text-navy">{{ $count }}</p></div>@endforeach
    </div>
    <div class="card mb-6"><h2 class="!text-lg mb-3">By status</h2>
        <ul class="flex flex-wrap gap-2">@foreach (\App\Models\Enquiry::STATUSES as $key => $label)<li><a class="btn-outline" href="{{ route('admin.enquiries.index', ['status' => $key]) }}">{{ $label }}: {{ $statuses[$key] ?? 0 }}</a></li>@endforeach</ul>
    </div>
    <div class="card mb-6"><h2 class="!text-lg mb-3">Quick actions</h2>
        <div class="flex flex-wrap gap-2">
            <a class="btn-navy" href="{{ route('admin.enquiries.index', ['status' => 'new']) }}">Work new enquiries</a>
            <a class="btn-outline" href="{{ route('admin.resource.create', 'companies') }}">Add a company</a>
            <a class="btn-outline" href="{{ route('admin.resource.create', 'services') }}">Add a service</a>
            <a class="btn-outline" href="{{ route('admin.enquiries.export') }}">Export CSV</a>
        </div>
    </div>
    <div class="card"><h2 class="!text-lg mb-3">Recent enquiries</h2>@include('admin.enquiries._table', ['enquiries' => $recent])</div>
</x-admin>
