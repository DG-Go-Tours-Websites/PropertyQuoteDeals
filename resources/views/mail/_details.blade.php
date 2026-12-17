**Reference:** {{ $enquiry->reference }}<br>
**Service:** {{ $enquiry->category->name }}<br>
**Problem:** {{ $enquiry->problem }}<br>
@foreach ($enquiry->category->form['questions'] ?? [] as $q)
@if ($enquiry->answers[$q['key']] ?? null)
**{{ $q['label'] }}:** {{ \App\Models\Enquiry::plain($enquiry->answers[$q['key']]) }}<br>
@endif
@endforeach
**Property:** {{ $enquiry->property_type }}<br>
**Urgency:** {{ $enquiry->urgency }}<br>
**Location:** {{ \App\Models\Enquiry::plain($enquiry->town) }}, {{ $enquiry->county }} {{ \App\Models\Enquiry::plain($enquiry->eircode) }}<br>
**Name:** {{ \App\Models\Enquiry::plain($enquiry->first_name) }}<br>
**Phone:** {{ \App\Models\Enquiry::plain($enquiry->phone) }}<br>
**Email:** {{ $enquiry->email ? \App\Models\Enquiry::plain($enquiry->email) : 'Not given' }}<br>
**Best time:** {{ $enquiry->best_time ?? 'Any time' }}

@if ($enquiry->details)
**Notes:** {{ \App\Models\Enquiry::plain($enquiry->details) }}
@endif
