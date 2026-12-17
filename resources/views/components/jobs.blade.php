{{-- The jobs companies take on. Phones: photo beside the words. Wider screens: photo on top.
     A card with a photo can preselect its answer in the quiz. --}}
@props(['heading', 'intro', 'pictured', 'listed', 'jobs', 'services', 'also' => null, 'drain' => false])
@php
    $card = 'group flex h-full overflow-hidden rounded-panel border border-line bg-white transition-shadow duration-200 hover:shadow-[0_24px_50px_-28px_rgb(27_31_49/0.45)] flex-col';
    $columns = $drain ? 'lg:grid-cols-3' : 'lg:grid-cols-4';
@endphp
<section class="section">
    <div class="wrap">
        <div class="mx-auto max-w-3xl text-center">
            <h2>{{ $heading }}</h2>
            @if ($intro)<p class="mt-5 text-lg leading-8 text-muted">{{ $intro }}</p>@endif
            <p class="mt-6 inline-block rounded-full px-5 py-2 text-sm font-bold text-navy" style="background: var(--accent-tint)">Tap your problem to start your quote</p>
        </div>

        <ul class="rail mt-6 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:mt-16 {{ $columns }} lg:gap-8">
            @foreach ($pictured as $item)
                @php([$photo, $pick] = $jobs[$item['title']])
                <li>
                    <a href="#quote" class="{{ $card }}" @if ($pick) @click="$dispatch('pick-problem', @js($pick))" @endif>
                        <span class="relative block aspect-[4/3] w-full shrink-0 overflow-hidden">
                            <x-picture :base="'images/'.$photo" alt="" sizes="(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 80vw" class="absolute inset-0 size-full object-cover transition-transform duration-300 group-hover:scale-105" />
                        </span>
                        <span class="flex flex-1 flex-col p-4 sm:p-6">
                            <span class="font-display text-lg font-extrabold leading-snug text-navy">{{ $item['title'] }}</span>
                            <span class="mt-2 flex-1 text-sm leading-6 text-muted">{{ $item['text'] }}</span>
                            <span class="mt-4 flex items-center gap-2 text-sm font-bold" style="color: var(--accent-text)">Get quotes <x-icon name="arrow" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                        </span>
                    </a>
                </li>
            @endforeach
            @foreach ($listed as $item)
                <li>
                    <a href="#quote" class="{{ $card }} !border-transparent" style="background: var(--cream)">
                        <span class="flex flex-1 flex-col p-5 sm:p-6">
                            <span class="mb-4 hidden size-12 items-center justify-center rounded-full sm:flex" style="background: var(--accent); color: var(--accent-ink)"><x-icon name="home" class="size-6" /></span>
                            <span class="font-display text-lg font-extrabold leading-snug text-navy">{{ $item['title'] }}</span>
                            <span class="mt-2 flex-1 text-sm leading-6 text-muted">{{ $item['text'] }}</span>
                            <span class="mt-4 flex items-center gap-2 text-sm font-bold" style="color: var(--accent-text)">Get quotes <x-icon name="arrow" class="size-4 transition-transform group-hover:translate-x-1" /></span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>

        @if ($also)<p class="mt-8 text-center text-muted">{{ $also }}</p>@endif
        @if ($services->isNotEmpty())
            <ul class="mt-8 flex flex-wrap justify-center gap-3">@foreach ($services as $s)<li><a class="btn-outline" href="{{ url('/services/'.$s->slug) }}">{{ $s->name }}</a></li>@endforeach</ul>
        @endif
    </div>
</section>
