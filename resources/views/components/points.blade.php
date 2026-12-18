@props(['items'])
{{-- Three trust cards under the hero. Cards on a soft tinted band; a swipeable row on phones, three across from sm up. --}}
<section class="py-8 sm:py-12" style="background: var(--cream)">
    <div class="wrap"><ul class="rail !pt-0 !pb-3 sm:grid-cols-3 sm:gap-5 sm:!pb-0">
        @foreach ($items as $i => $item)
            <li class="group flex items-start gap-4 rounded-panel border border-line bg-white p-5 shadow-[0_2px_10px_rgba(26,31,51,.06)] transition-[translate,box-shadow] duration-200 hover:-translate-y-0.5 hover:shadow-[0_10px_28px_rgba(26,31,51,.10)] sm:p-6">
                <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="['shield', 'quotes', 'pin'][$i] ?? 'check'" class="size-7" /></span>
                <div class="min-w-0">
                    <h3 class="!text-lg font-extrabold leading-tight">{{ $item['title'] }}</h3>
                    <p class="mt-1.5 text-[15px] leading-6 text-muted">{{ $item['text'] }}</p>
                </div>
            </li>
        @endforeach
    </ul></div>
</section>
