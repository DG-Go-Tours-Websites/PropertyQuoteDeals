@props(['heading', 'text', 'eyebrow' => null, 'crossText' => null, 'crossCategory' => null])
<section class="relative overflow-hidden py-20 sm:py-28" style="background: var(--accent); color: var(--accent-ink)">
    <span class="pointer-events-none absolute -left-24 -top-24 size-72 rounded-full bg-white/10" aria-hidden="true"></span>
    <span class="pointer-events-none absolute -bottom-32 -right-20 size-96 rounded-full bg-black/5" aria-hidden="true"></span>
    <div class="wrap relative flex flex-col items-center text-center">
        @if ($eyebrow)<p class="mb-3 text-sm font-bold uppercase tracking-widest sm:text-base">{{ $eyebrow }}</p>@endif
        <h2 class="max-w-3xl !text-current !text-3xl sm:!text-5xl">{{ $heading }}</h2>
        <p class="mt-5 max-w-2xl text-lg sm:text-xl">{{ $text }}</p>

        <div class="mt-9 flex w-full flex-col items-stretch justify-center gap-3 sm:w-auto sm:flex-row sm:flex-wrap">{{ $slot }}</div>

        <ul class="mt-9 flex flex-col items-center gap-x-8 gap-y-2 text-sm font-semibold sm:flex-row sm:text-base">
            @foreach (['Free to use', 'No obligation', 'Up to 3 quotes'] as $point)
                <li class="flex items-center gap-2"><x-icon name="check" class="size-5" />{{ $point }}</li>
            @endforeach
        </ul>

        @if ($crossCategory)
            <p class="mt-10 border-t border-current/20 pt-6 text-sm sm:text-base">{{ $crossText }}
                <a class="inline-block py-2 font-bold underline underline-offset-4" href="{{ $crossCategory->url() }}">{{ $crossCategory->content['quote_label'] }}</a></p>
        @endif
    </div>
</section>
