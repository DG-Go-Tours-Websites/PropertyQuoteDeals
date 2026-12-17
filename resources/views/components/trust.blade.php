@props(['heading', 'intro' => null])
<section class="band" style="background: var(--cream)">
    <div class="wrap text-center">
        <h2 class="!text-xl sm:!text-2xl">{{ $heading }}</h2>
        @if ($intro)<p class="mx-auto mt-2 max-w-3xl text-sm text-muted">{{ $intro }}</p>@endif
        <ul class="mt-6 grid grid-cols-2 gap-y-5 text-left text-sm font-semibold text-navy lg:grid-cols-4 lg:divide-x lg:divide-line">
            @foreach (['shield' => 'Free to use, with no obligation', 'quotes' => 'Up to 3 quotes to compare', 'home' => 'For homes, rentals and businesses', 'pin' => 'Local companies across Ireland'] as $icon => $text)
                <li class="flex items-center gap-3 lg:justify-center lg:px-4">
                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="$icon" class="size-6" /></span>
                    <span class="max-w-40">{{ $text }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
