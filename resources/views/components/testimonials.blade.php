@props(['testimonials'])
<ul class="grid gap-4 md:grid-cols-2">
    @foreach ($testimonials as $t)
        <li class="card"><blockquote class="leading-7">“{{ $t->quote }}”</blockquote><p class="mt-3 text-sm font-semibold text-navy">{{ $t->name }}@if ($t->location), {{ $t->location }}@endif</p></li>
    @endforeach
</ul>
