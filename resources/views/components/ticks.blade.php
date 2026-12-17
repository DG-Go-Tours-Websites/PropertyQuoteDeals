@props(['items'])
<ul {{ $attributes->class(['flex flex-wrap gap-x-6 gap-y-2 text-sm font-semibold text-navy']) }}>
    @foreach ($items as $item)
        <li class="flex items-center gap-2">
            <span class="flex size-6 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon class="size-3.5" /></span>{{ $item }}
        </li>
    @endforeach
</ul>
