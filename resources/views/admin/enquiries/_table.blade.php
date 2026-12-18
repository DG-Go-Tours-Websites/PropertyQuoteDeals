<div class="overflow-x-auto">
    <table>
        <thead><tr>@foreach (['Lead', 'Service', 'Location', 'Received', 'Status'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
        <tbody>
            @forelse ($enquiries as $e)
                <tr>
                    <td><a class="font-semibold text-navy hover:underline" href="{{ route('admin.enquiries.show', $e) }}">{{ $e->full_name }}</a><p class="text-xs text-muted">{{ $e->reference }} · {{ $e->phone }}</p></td>
                    <td>{{ $e->category->name }}</td>
                    <td>{{ implode(', ', array_filter([$e->town, $e->county])) }}</td>
                    <td class="whitespace-nowrap text-muted">{{ $e->created_at->timezone('Europe/Dublin')->format('d M, H:i') }}</td>
                    <td><span class="badge badge-{{ $e->status }}">{{ \App\Models\Enquiry::STATUSES[$e->status] ?? $e->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5" class="py-8 text-center text-muted">No enquiries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
