<div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead><tr class="border-b border-line">@foreach (['Reference', 'Received', 'Service', 'Name', 'Location', 'Status'] as $h)<th class="py-2 pr-4">{{ $h }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($enquiries as $e)
                <tr class="border-b border-line">
                    <td class="py-2.5 pr-4"><a class="font-semibold underline" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->reference }}</a></td>
                    <td class="pr-4 whitespace-nowrap">{{ $e->created_at->timezone('Europe/Dublin')->format('d M H:i') }}</td>
                    <td class="pr-4">{{ $e->category->name }}</td><td class="pr-4">{{ $e->first_name }}</td>
                    <td class="pr-4">{{ $e->town }}, {{ $e->county }}</td><td>{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-4 text-muted">No enquiries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
