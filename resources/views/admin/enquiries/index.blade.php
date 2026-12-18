<x-admin title="Enquiries">
    <x-slot:actions><a class="btn-outline" href="{{ route('admin.enquiries.export', request()->query()) }}">Export CSV</a></x-slot:actions>
    <form method="get" class="card mb-4 grid gap-3 sm:grid-cols-3 lg:grid-cols-6">
        <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, phone, ref" aria-label="Search">
        <select class="input" name="category" aria-label="Service"><option value="">All services</option>@foreach ($categories as $id => $name)<option value="{{ $id }}" @selected(request('category') == $id)>{{ $name }}</option>@endforeach</select>
        <select class="input" name="county" aria-label="County"><option value="">All counties</option>@foreach ($counties as $county)<option @selected(request('county') === $county)>{{ $county }}</option>@endforeach</select>
        <select class="input" name="status" aria-label="Status"><option value="">All statuses</option>@foreach (\App\Models\Enquiry::STATUSES as $key => $label)<option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>@endforeach</select>
        <input class="input" type="date" name="from" value="{{ request('from') }}" aria-label="From date">
        <input class="input" type="date" name="to" value="{{ request('to') }}" aria-label="To date">
        <div class="flex gap-2 sm:col-span-3 lg:col-span-6">
            <button class="btn-navy">Filter</button><a class="btn-outline" href="{{ route('admin.enquiries.index') }}">Clear</a>
        </div>
    </form>
    <div class="card">@include('admin.enquiries._table')<div class="mt-4">{{ $enquiries->links() }}</div></div>
</x-admin>
