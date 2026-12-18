@props(['items'])
{{-- Trust row under the hero: haloed icon, title, short rule, one line of text, fading hairline dividers. A swipeable row on phones. --}}
<section class="relative overflow-hidden border-b border-line py-10 sm:py-14" style="background: linear-gradient(180deg, #fff 0%, var(--cream) 100%)">
    <div class="pointer-events-none absolute inset-0 opacity-[.5]" aria-hidden="true" style="background-image: linear-gradient(45deg, transparent 49.4%, rgba(26,31,51,.05) 49.4% 50.6%, transparent 50.6%), linear-gradient(-45deg, transparent 49.4%, rgba(26,31,51,.05) 49.4% 50.6%, transparent 50.6%); background-size: 36px 36px; -webkit-mask-image: linear-gradient(180deg, transparent, #000 70%); mask-image: linear-gradient(180deg, transparent, #000 70%)"></div>
    <div class="wrap relative">
        <ul class="rail !pt-0 !pb-2 sm:grid-cols-3 sm:gap-0 sm:!pb-0">
            @foreach ($items as $i => $item)
                <li class="group relative flex flex-col items-center px-4 text-center sm:px-10">
                    @unless ($loop->first)<span class="absolute inset-y-2 left-0 hidden w-px sm:block" style="background: linear-gradient(180deg, transparent, var(--color-line) 25%, var(--color-line) 75%, transparent)" aria-hidden="true"></span>@endunless
                    <span class="grid size-[5.25rem] place-items-center rounded-full border border-dashed transition-transform duration-300 group-hover:scale-105" style="border-color: var(--logo)">
                        <span class="grid size-16 place-items-center rounded-full shadow-[0_6px_16px_rgba(26,31,51,.10)]" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="['shield', 'quotes', 'pin'][$i] ?? 'check'" class="size-7" /></span>
                    </span>
                    <h3 class="mt-5 !text-xl font-extrabold leading-tight tracking-tight sm:!text-[1.35rem]">{{ $item['title'] }}</h3>
                    <span class="my-3 block h-0.5 w-8 rounded-full" style="background: var(--logo)"></span>
                    <p class="max-w-[17rem] text-[15px] leading-6 text-ink/75">{{ $item['text'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
