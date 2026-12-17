@props(['heading', 'text', 'accent' => null])
{{-- What drives the price. No figures here: the text field in Admin carries any a company can support. --}}
@php
    $factors = $accent === 'drain' ? [
        ['warning', 'The problem', 'A slow sink and a collapsed pipe are very different jobs.'],
        ['pin', 'Access', 'How easy the drain is to reach.'],
        ['clock', 'Timing', 'Emergency call-outs can cost more.'],
        ['plus', 'Extras', 'CCTV surveys and repairs can be extra.'],
    ] : [
        ['warning', 'The pest', 'Wasps, rats and bed bugs need different treatments.'],
        ['plus', 'How far it has spread', 'A few ants and a full infestation are different jobs.'],
        ['home', 'The property', 'Its size and the number of rooms.'],
        ['repeat', 'Number of visits', 'Some problems need more than one.'],
    ];
    [$intro, $rest] = array_pad(preg_split('/\R{2,}/', trim($text), 2), 2, '');
@endphp
<section class="section">
    <div class="wrap max-w-6xl">
        <div class="mx-auto max-w-3xl text-center">
            <h2>{{ $heading }}</h2>
            <p class="mt-5 text-lg leading-8 text-muted">{{ $intro }}</p>
        </div>
        <ul class="mt-12 grid gap-4 sm:grid-cols-2 sm:gap-6 lg:mt-16 lg:grid-cols-4">
            @foreach ($factors as [$icon, $title, $line])
                <li class="flex gap-4 rounded-panel border border-line bg-white p-5 sm:flex-col sm:p-7">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="$icon" class="size-7" /></span>
                    <div>
                        <h3 class="!text-lg">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-6 text-muted">{{ $line }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
        @if ($rest)
            <div class="mt-10 flex flex-col items-center gap-6 rounded-panel px-6 py-8 text-center sm:px-10 md:flex-row md:justify-between md:text-left" style="background: var(--accent-tint)">
                <p class="max-w-2xl whitespace-pre-line text-lg font-semibold leading-8 text-navy">{{ $rest }}</p>
                <a href="#quote" class="btn-accent shrink-0 !px-8">Get My Free Quotes <x-icon name="arrow" /></a>
            </div>
        @endif
    </div>
</section>
