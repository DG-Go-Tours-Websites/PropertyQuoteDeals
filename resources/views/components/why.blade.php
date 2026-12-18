@props(['items', 'heading', 'lead' => null])
@if ($items)
{{-- Left: heading and a short lead. Right: the reasons as numbered rows with icon tiles (cards in a swipeable row on phones). --}}
<section class="section">
    <div class="wrap grid gap-8 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-16">
        <div class="lg:sticky lg:top-28 lg:self-start">
            <h2 class="text-center lg:text-left">{{ $heading }}</h2>
            <span class="mx-auto mt-5 block h-1 w-12 rounded-full lg:mx-0" style="background: var(--accent)"></span>
            @if ($lead)<p class="mt-5 text-center text-lg leading-8 text-muted lg:text-left">{{ $lead }}</p>@endif
        </div>
        <ul class="rail !pt-0 sm:!block sm:divide-y sm:divide-line sm:border-y sm:border-line lg:!mt-0">
            @foreach ($items as $i => $item)
                <li class="relative flex gap-4 rounded-panel border border-line bg-white p-5 sm:gap-5 sm:rounded-none sm:border-0 sm:bg-transparent sm:px-0 sm:py-6">
                    <span class="relative flex size-12 shrink-0 items-center justify-center rounded-2xl shadow-[0_4px_12px_rgba(26,31,51,.10)] sm:size-14" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="['form', 'quotes', 'pin', 'shield', 'home', 'people'][$i] ?? 'check'" class="size-6 sm:size-7" /></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold tracking-widest text-muted" aria-hidden="true">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="!text-lg sm:!text-xl">{{ $item['title'] }}</h3>
                        <p class="mt-1.5 leading-7 text-muted">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
