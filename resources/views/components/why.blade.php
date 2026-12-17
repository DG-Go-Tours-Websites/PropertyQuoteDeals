@props(['items', 'heading'])
@if ($items)
<section class="section">
    <div class="wrap max-w-5xl">
        <h2 class="text-center">{{ $heading }}</h2>
        <ul class="rail mt-4 sm:mt-10 sm:gap-5 sm:grid-cols-2 {{ count($items) > 4 ? 'lg:grid-cols-3' : '' }}">
            @foreach ($items as $item)
                <li class="flex gap-4 rounded-ui border border-line p-5">
                    <span class="flex size-10 shrink-0 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon name="check" /></span>
                    <div>
                        <h3 class="!text-lg">{{ $item['title'] }}</h3>
                        <p class="mt-1 leading-7 text-muted">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
