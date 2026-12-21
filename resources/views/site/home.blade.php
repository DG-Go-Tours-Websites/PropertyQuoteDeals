@php
    use App\Models\Setting;
    $h1 = Setting::get('home_h1', 'Get Up to 3 Free Quotes From Local Companies');
    $faqSchema = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->all()];
@endphp
<x-layout :title="Setting::get('home_seo_title', $h1)" :description="Setting::get('home_seo_description')" :canonical="\App\Support\Site::main()" :schema="$faqs->isNotEmpty() ? [$faqSchema] : []">
    <x-hero-quiz base="images/home-hero" alt="A family and their dog sitting in a garden">
        <h1 class="!text-[1.9rem] !text-white sm:!text-5xl">{{ $h1 }}</h1>
        <p class="mt-4 hidden text-lg leading-8 text-white/85 sm:block">{{ Setting::get('home_intro') }}</p>
        <x-ticks class="mt-4 max-sm:hidden justify-center !text-white lg:justify-start" :items="['Free to use', 'No obligation', 'Up to 3 quotes']" />
        <x-slot:quiz>
            <p class="text-center text-sm font-medium text-muted">Free · No obligation · About 2 minutes</p>
            <h2 class="mt-2 !text-xl sm:!text-2xl text-center">What do you need help with?</h2>
            <div class="mt-5 grid grid-cols-2 gap-3">
                @foreach ($categories as $c)
                    <a class="tile theme-{{ $c->accent }}" href="{{ $c->url() }}#quote">
                        @if (in_array($c->accent, ['drain', 'pest'], true))
                            <x-picture :base="$c->accent === 'drain' ? 'images/plughole' : 'images/pest-wasp'" alt="" sizes="16rem" :eager="true" class="aspect-square w-full object-cover" />
                        @else
                            <span class="grid aspect-square w-full place-items-center" style="background: radial-gradient(circle at 30% 20%, #fff 0, var(--accent-tint) 55%, color-mix(in srgb, var(--accent) 22%, var(--accent-tint)) 100%); color: var(--accent-text)"><span class="grid size-24 place-items-center rounded-full bg-white shadow-[0_8px_24px_-8px_rgba(15,23,42,.35)] ring-4 sm:size-28" style="--tw-ring-color: color-mix(in srgb, var(--accent) 25%, transparent)"><x-icon :name="$c->content['icon'] ?? 'home'" class="size-14 sm:size-16" /></span></span>
                        @endif
                        <span class="flex min-h-[3.25rem] items-center justify-center gap-1.5 px-2 py-3 text-center text-sm font-bold leading-tight sm:text-base" style="background: var(--accent); color: var(--accent-ink)">{{ $c->name }} <x-icon name="arrow" class="size-4" /></span>
                    </a>
                @endforeach
            </div>
        </x-slot:quiz>
    </x-hero-quiz>

    <x-trust heading="Helping Homeowners in Mullingar, Westmeath, the Midlands and Across Ireland" />

    <section class="section">
        <div class="wrap">
            <h2 class="!text-2xl sm:!text-3xl text-center">Our Services</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($categories as $c)
                    <article class="theme-{{ $c->accent }} lift flex flex-col overflow-hidden rounded-panel border border-line">
                        @if (in_array($c->accent, ['drain', 'pest'], true))
                            <a href="{{ $c->url() }}" tabindex="-1" aria-hidden="true" class="photo block aspect-[16/9] !rounded-none"><x-picture :base="$c->accent === 'drain' ? 'images/sink-water' : 'images/pest-wasp'" alt="" sizes="(min-width: 768px) 50vw, 100vw" /></a>
                        @else
                            <a href="{{ $c->url() }}" tabindex="-1" aria-hidden="true" class="grid aspect-[16/9] place-items-center" style="background: var(--accent-tint); color: var(--accent-text)"><x-icon :name="$c->content['icon'] ?? 'home'" class="size-24" /></a>
                        @endif
                        <div class="flex flex-1 flex-col items-start border-t-8 p-6" style="border-color: var(--accent)">
                            <h3 class="!text-2xl">{{ $c->name }}</h3>
                            <p class="mt-2 text-muted">{{ $c->content['card_text'] }}</p>
                            <p class="mt-2 flex-1 text-sm text-muted">{{ $c->content['card_list'] }}</p>
                            <a class="btn-accent mt-5" href="{{ $c->url() }}">See {{ $c->name }} <x-icon name="arrow" /></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <x-reviews-band :testimonials="$testimonials" />

    <x-coverage />

    <x-checks />

    <x-comparison />

<x-steps :chips="['Blocked drain', 'Rats', 'Wasps', 'Bad smell']" :items="[
        ['title' => 'Tell Us What You Need', 'text' => 'Pick your service and answer a few quick questions. It takes about 2 minutes.'],
        ['title' => 'We Match You With Local Companies', 'text' => 'We send your request to up to 3 local companies that cover your area.'],
        ['title' => 'Compare and Choose', 'text' => 'The companies contact you with their quotes. Pick one, or none.'],
    ]" />

    <x-why heading="Why Use Property Quote Deals?" lead="One short form, up to 3 local quotes to compare, and no cost or obligation." :items="[
        ['title' => 'One Form, Not Lots of Calls', 'text' => 'Fill in one short form instead of ringing round.'],
        ['title' => 'Up to 3 Quotes to Compare', 'text' => 'See different prices and timings side by side.'],
        ['title' => 'Local Companies', 'text' => 'We match you with companies that cover your area, including Mullingar, Westmeath and the Midlands.'],
        ['title' => 'Free, With No Pressure', 'text' => 'It costs nothing to use. You only pay the company you choose, and you never have to accept a quote.'],
        ['title' => 'Serving Homeowners Across Ireland', 'text' => 'Based in the Midlands, matching people with local companies across the country.'],
    ]" />

    <x-checklist />

    <x-about-us />

    <x-faqs :faqs="$faqs" />

    <x-cta eyebrow="Ready to Get Your Quotes?" heading="Get Your Free Quotes Today" text="Pick a service and tell us what you need. It takes about 2 minutes.">
        @foreach ($categories as $c)<a class="btn-navy" href="{{ $c->url() }}#quote">{{ $c->content['quote_label'] }} <x-icon name="arrow" /></a>@endforeach
    </x-cta>
</x-layout>
