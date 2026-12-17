{{-- Landing page hero: headline on a darkened photo, with the quiz beside it (below it on phones). --}}
@props(['base', 'alt' => '', 'focus' => '50% 30%', 'quiz'])
<section class="relative isolate overflow-hidden bg-navy">
    <x-picture :base="$base" :alt="$alt" sizes="100vw" :eager="true" class="absolute inset-0 -z-10 size-full object-cover" style="object-position: {{ $focus }}" />
    <div class="absolute inset-0 -z-10 bg-navy/80 lg:bg-transparent lg:bg-linear-to-r lg:from-navy lg:via-navy/85 lg:to-navy/45"></div>
    <div class="wrap grid items-center gap-6 py-7 sm:py-14 lg:grid-cols-[1fr_minmax(0,32rem)] lg:gap-14 lg:py-20">
        <div class="hero-in text-center lg:text-left">{{ $slot }}</div>
        <div id="quote" class="mx-auto w-full max-w-lg scroll-mt-24 rounded-panel border-t-8 bg-white p-4 shadow-2xl sm:p-7" style="border-color: var(--accent)">{{ $quiz }}</div>
    </div>
</section>
