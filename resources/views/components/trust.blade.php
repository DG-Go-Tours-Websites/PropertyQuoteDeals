@props(['heading', 'intro' => null])
{{-- Home trust row: same look as the points row on the service pages, four short claims. --}}
<section class="relative overflow-hidden border-b border-line py-10 sm:py-14" style="background: linear-gradient(180deg, #fff 0%, var(--cream) 100%)">
    <div class="pointer-events-none absolute inset-0 opacity-[.5]" aria-hidden="true" style="background-image: linear-gradient(45deg, transparent 49.4%, rgba(26,31,51,.05) 49.4% 50.6%, transparent 50.6%), linear-gradient(-45deg, transparent 49.4%, rgba(26,31,51,.05) 49.4% 50.6%, transparent 50.6%); background-size: 36px 36px; -webkit-mask-image: linear-gradient(180deg, transparent, #000 70%); mask-image: linear-gradient(180deg, transparent, #000 70%)"></div>
    <div class="wrap relative text-center">
        <h2 class="mx-auto max-w-3xl !text-xl sm:!text-2xl">{{ $heading }}</h2>
        @if ($intro)<p class="mx-auto mt-2 max-w-3xl text-sm text-muted">{{ $intro }}</p>@endif
        <span class="mx-auto mt-4 block h-0.5 w-8 rounded-full" style="background: var(--logo)"></span>
        <ul class="mt-8 grid grid-cols-2 gap-x-3 gap-y-8 lg:grid-cols-4 lg:gap-x-0">
            @foreach (['shield' => 'Free to use, with no obligation', 'quotes' => 'Up to 3 quotes to compare', 'home' => 'For homes, rentals and businesses', 'pin' => 'Local companies across Ireland'] as $icon => $text)
                <li class="group relative flex flex-col items-center px-2 sm:px-6">
                    @unless ($loop->first)<span class="absolute inset-y-2 left-0 hidden w-px lg:block" style="background: linear-gradient(180deg, transparent, var(--color-line) 25%, var(--color-line) 75%, transparent)" aria-hidden="true"></span>@endunless
                    <span class="grid size-[4.5rem] place-items-center rounded-full border border-dashed transition-transform duration-300 group-hover:scale-105 sm:size-[5.25rem]" style="border-color: var(--logo)">
                        <span class="grid size-14 place-items-center rounded-full shadow-[0_6px_16px_rgba(26,31,51,.10)] sm:size-16" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="$icon" class="size-6 sm:size-7" /></span>
                    </span>
                    <p class="mt-4 max-w-[12rem] text-[15px] font-bold leading-snug text-navy sm:text-base">{{ $text }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
