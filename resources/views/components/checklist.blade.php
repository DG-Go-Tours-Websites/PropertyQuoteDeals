@props(['accent' => null])
{{-- General advice for comparing quotes: each question, and what a good answer sounds like. --}}
@php
    $questions = [
        ['Are you insured for this kind of work?', 'They tell you who insures them and can show proof.'],
        ['What exactly is included in the price?', 'A written list of what the price covers.'],
        ['Is the price fixed, or an estimate?', 'A fixed price in writing, or a clear reason it could change.'],
        match ($accent) {
            'drain' => ['Will it need a camera survey, and is that extra?', 'They say up front whether a survey is needed and what it costs.'],
            'pest' => ['What will you use, and is it safe around children and pets?', 'They name the product and say how long to keep away from treated areas.'],
            default => ['When can you start?', 'A date you can plan around.'],
        },
        ['Is a follow-up visit needed, and what does it cost?', 'They say how many visits to expect and the cost of each.'],
        ['What happens if the problem comes back?', 'A written promise to return, with its terms.'],
    ];
@endphp
<section class="section bg-navy text-white">
    <div class="wrap max-w-6xl">
        <div class="mx-auto max-w-3xl text-center">
            <h2 class="!text-white">Before You Accept a Quote</h2>
            <p class="mt-5 text-lg leading-8 text-white/80">The cheapest quote isn't always the best one. Ask every company the same six questions, so you compare like with like.</p>
        </div>
        <ol class="mt-12 grid gap-x-16 gap-y-10 sm:grid-cols-2 lg:mt-16 lg:gap-y-14">
            @foreach ($questions as $i => [$question, $good])
                <li class="flex gap-5 border-t border-white/15 pt-6 sm:gap-6">
                    <span class="w-14 shrink-0 font-display text-5xl font-extrabold leading-none tabular-nums sm:w-[4.5rem] sm:text-6xl" style="color: var(--accent-on-navy)" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
                    <div>
                        <h3 class="!text-xl !text-white">{{ $question }}</h3>
                        <p class="mt-3 leading-7 text-white/75"><strong class="font-bold text-white">Listen for:</strong> {{ $good }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
        <div class="mt-14 text-center"><a href="#quote" class="btn-accent !px-8">Get My Free Quotes <x-icon name="arrow" /></a></div>
    </div>
</section>
