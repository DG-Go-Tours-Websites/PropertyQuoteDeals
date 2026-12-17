@php($label = \App\Support\AdminResources::all()[$resource])
<x-admin :title="$label">
    @unless ($def['locked'] ?? false)<a class="btn-navy mb-4" href="{{ route('admin.resource.create', $resource) }}">Add new</a>@endunless
    <div class="card overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead><tr class="border-b border-line">@foreach ($def['columns'] as $heading)<th class="py-2 pr-4">{{ $heading }}</th>@endforeach<th class="py-2">Actions</th></tr></thead>
            <tbody>
                @forelse ($records as $record)
                    <tr class="border-b border-line align-top">
                        @foreach ($def['columns'] as $column => $heading)<td class="py-2.5 pr-4">{{ data_get($record, $column) }}</td>@endforeach
                        <td class="py-1.5"><div class="flex flex-wrap items-center gap-2">
                            <a class="btn-outline !min-h-0 !px-3 !py-1.5" href="{{ route('admin.resource.edit', [$resource, $record->id]) }}">Edit</a>
                            @foreach ($def['toggles'] ?? [] as $field => $name)
                                <form method="post" action="{{ route('admin.resource.toggle', [$resource, $record->id, $field]) }}">@csrf<button class="btn-outline !min-h-0 !px-3 !py-1.5" aria-pressed="{{ $record->{$field} ? 'true' : 'false' }}">{{ $name }}: {{ $record->{$field} ? 'Yes' : 'No' }}</button></form>
                            @endforeach
                            @if ($def['sortable'] ?? false)
                                @foreach (['up' => '↑', 'down' => '↓'] as $direction => $arrow)
                                    <form method="post" action="{{ route('admin.resource.move', [$resource, $record->id, $direction]) }}">@csrf<button class="btn-outline !min-h-0 !px-3 !py-1.5" aria-label="Move {{ $direction }}">{{ $arrow }}</button></form>
                                @endforeach
                            @endif
                            @if ($resource === 'services')<a class="underline" target="_blank" href="{{ $record->url() }}{{ $record->is_published ? '' : '?preview='.$record->previewToken() }}">{{ $record->is_published ? 'View' : 'Preview' }}</a>@endif
                        </div></td>
                    </tr>
                @empty
                    <tr><td class="py-4 text-muted" colspan="9">Nothing here yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-4">{{ $records->links() }}</div>
    </div>
</x-admin>
