{{-- Service page hero: words on the left, photo on the right behind a slanted accent edge. --}}
@props(['base', 'alt'])
<section class="relative overflow-hidden bg-white">
    <div class="h-56 sm:h-80 lg:absolute lg:inset-y-0 lg:right-0 lg:h-auto lg:w-[56%]">
        <div class="size-full lg:[clip-path:polygon(17%_0,100%_0,100%_100%,0_100%)]" style="background: var(--accent)">
            <div class="size-full lg:pl-2.5 lg:[clip-path:polygon(2.5%_0,100%_0,100%_100%,0_100%)]">
                <x-picture :base="$base" :alt="$alt" sizes="(min-width: 1024px) 56vw, 100vw" :eager="true" class="size-full object-cover lg:[clip-path:polygon(17%_0,100%_0,100%_100%,0_100%)]" />
            </div>
        </div>
    </div>
    <div class="wrap relative pointer-events-none">
        <div class="hero-in pointer-events-auto py-10 sm:py-16 lg:flex lg:min-h-[40rem] lg:w-[46%] lg:flex-col lg:justify-center lg:py-24">{{ $slot }}</div>
    </div>
</section>
