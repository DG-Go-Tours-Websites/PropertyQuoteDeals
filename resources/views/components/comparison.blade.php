{{-- Ringing round yourself against one form. Only statements that are true of the service itself.
     Both columns list the same four moments in the same order, so they read across. --}}
@php
    $old = [
        ['Finding companies', 'Search online and check who covers your area'],
        ['Getting in touch', 'Ring each one and hope they answer'],
        ['Explaining the job', 'Go through it again on every call'],
        ['Hearing back', 'Keep track of who said they would call'],
    ];
    $new = [
        ['Finding companies', 'We pick companies that cover your area'],
        ['Getting in touch', 'Fill in one short form, in about 2 minutes'],
        ['Explaining the job', 'Explain the problem once'],
        ['Hearing back', 'Up to 3 companies contact you with quotes'],
    ];
@endphp
<section class="section bg-mist">
    <div class="wrap max-w-5xl">
        <div class="text-center">
            <h2>Ringing Round vs One Form</h2>
            <p class="mt-5 text-lg text-muted">The same job, two ways of getting quotes.</p>
        </div>

        <div class="rail relative mt-6 sm:mt-12 sm:gap-14 md:grid-cols-2 md:gap-0 lg:mt-16">
            <div class="rounded-panel border border-line bg-white px-6 py-8 sm:px-10 sm:py-10 md:rounded-r-none md:border-r-0 md:pr-14">
                <h3 class="!text-xl sm:!text-2xl !text-muted">Ringing round yourself</h3>
                <ul class="mt-6 divide-y divide-line">
                    @foreach ($old as [$moment, $line])
                        <li class="flex gap-4 py-5 md:min-h-24">
                            <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full bg-line text-muted"><x-icon name="cross" class="size-4" /></span>
                            <p class="leading-6 text-muted"><span class="block text-xs font-bold uppercase tracking-wide">{{ $moment }}</span><span class="mt-1 block">{{ $line }}</span></p>
                        </li>
                    @endforeach
                </ul>
            </div>

            <span class="absolute left-1/2 top-1/2 z-10 hidden size-16 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full text-base font-extrabold ring-8 ring-mist md:flex" style="background: var(--accent); color: var(--accent-ink)" aria-hidden="true">VS</span>

            <div class="relative rounded-panel bg-navy px-6 py-8 text-white shadow-[0_30px_60px_-24px_rgb(27_31_49/0.55)] sm:px-10 sm:py-10 md:-my-4 md:py-14 md:pl-14">
                <span class="absolute -top-4 left-6 rounded-full px-4 py-1.5 text-xs font-extrabold uppercase tracking-wide sm:left-10" style="background: var(--accent); color: var(--accent-ink)">Less hassle</span>
                <h3 class="!text-xl sm:!text-2xl !text-white">One form with us</h3>
                <ul class="mt-6 divide-y divide-white/15">
                    @foreach ($new as [$moment, $line])
                        <li class="flex gap-4 py-5 md:min-h-24">
                            <span class="mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon class="size-4" /></span>
                            <p class="leading-6"><span class="block text-xs font-bold uppercase tracking-wide text-white/65">{{ $moment }}</span><span class="mt-1 block font-semibold">{{ $line }}</span></p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-12 text-center">
            @if (trim($slot))<div class="mb-5">{{ $slot }}</div>@endif
            <p class="text-sm text-muted">Either way you only pay the company you choose, and you never have to accept a quote.</p>
        </div>
    </div>
</section>
