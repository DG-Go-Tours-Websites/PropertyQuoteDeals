@props(['heading', 'text', 'accent' => null])
{{-- What drives the price. No figures here: the text field in Admin carries any a company can support. --}}
@php
    $factors = match ($accent) {
        'stairlift' => [
            ['stairs', 'The stairs', 'Straight, curved, with a landing or outdoors: each is a different job.'],
            ['plus', 'The type of lift', 'Platform lifts, wheelchair-user stairlifts and seated stairlifts differ.'],
            ['pin', 'Space', 'How much room there is at the top and bottom.'],
            ['home', 'Inside or outside', 'Outdoor lifts have different needs.'],
        ],
        'wetroom' => [
            ['home', 'The room', 'Its size and whether it is upstairs or downstairs.'],
            ['pin', 'Floor and drainage', 'Older floors and upstairs rooms can cost more.'],
            ['plus', 'Tiles and fittings', 'The finish and fittings you choose.'],
            ['clock', 'Timing', 'How soon you want the work done.'],
        ],
        default => null,
    } ?? ($accent === 'drain' ? [
        ['warning', 'The problem', 'A slow sink and a collapsed pipe are very different jobs.'],
        ['pin', 'Access', 'How easy the drain is to reach.'],
        ['clock', 'Timing', 'Emergency call-outs can cost more.'],
        ['plus', 'Extras', 'CCTV surveys and repairs can be extra.'],
    ] : [
        ['warning', 'The pest', 'Wasps, rats and bed bugs need different treatments.'],
        ['plus', 'How far it has spread', 'A few ants and a full infestation are different jobs.'],
        ['home', 'The property', 'Its size and the number of rooms.'],
        ['repeat', 'Number of visits', 'Some problems need more than one.'],
    ]);
    [$intro, $rest] = array_pad(preg_split('/\R{2,}/', trim($text), 2), 2, '');
@endphp
<section class="section">
    <div class="wrap max-w-6xl">
        <div class="mx-auto max-w-3xl text-center">
            <h2>{{ $heading }}</h2>
            <p class="mt-5 text-lg leading-8 text-muted">{{ $intro }}</p>
        </div>
        <ul class="rail mt-6 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:mt-16 lg:grid-cols-4">
            @foreach ($factors as [$icon, $title, $line])
                <li class="flex flex-col gap-4 rounded-panel border border-line bg-white p-6 sm:p-7">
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
