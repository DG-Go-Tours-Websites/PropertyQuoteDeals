@php
    $c = $category->content;
    $other = (isset($c['cross_slug']) ? \App\Models\Category::published()->where('slug', $c['cross_slug'])->first() : null)
        ?? \App\Models\Category::published()->whereKeyNot($category->id)->first();
    $schema = [['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $category->name.' quote matching', 'serviceType' => $category->name, 'areaServed' => 'IE', 'url' => $category->url(),
        'provider' => ['@type' => 'Organization', 'name' => \App\Models\Setting::get('brand_name'), 'url' => \App\Support\Site::main()]]];
    if ($faqs->isNotEmpty()) {
        $schema[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->all()];
    }
    $drain = $category->accent === 'drain';
    $heroAlt = match ($category->accent) {
        'drain' => 'A plumber’s hands tightening a pipe fitting',
        'pest' => 'A technician in a protective suit treating a living room',
        'stairlift' => 'A curved stairlift at the bottom of a carpeted staircase in a family home',
        'wetroom' => 'A level-access wet room with a glass screen and fold-down shower seat',
        default => 'A family at home in the garden',
    };
    // Job card title => [photo, form answer it selects]. A card without a photo is listed as text.
    $jobs = [
        'Drain Unblocking' => ['plughole', 'Blocked sink, bath or shower'], 'Drain Cleaning & Jetting' => ['rain-drain', null],
        'CCTV Drain Surveys' => ['drain-grate', 'CCTV drain survey'], 'Repairs & No-Dig Relining' => ['pipework', 'Drain repair or relining'],
        'Septic Tank Emptying' => ['septic', 'Septic tank'], 'Grease Trap Cleaning' => ['kitchen', 'Grease trap (business)'],
        'Rats & Mice' => ['pest-rat', 'Rats'], 'Wasps & Wasp Nests' => ['pest-wasp', 'Wasps'], 'Ants' => ['pest-ant', 'Ants'],
        'Bed Bugs & Fleas' => ['pest-bedbug', 'Bed bugs'], 'Cockroaches & Silverfish' => ['pest-cockroach', 'Cockroaches'],
        'Wheelchair Platform Stairlifts' => ['job-stairlift-platform', 'Wheelchair platform stairlift (the wheelchair stays on the platform)'],
        'Stairlifts for Wheelchair Users' => ['job-stairlift-transfer', 'Stairlift for a wheelchair user who transfers to a seat'],
        'Straight Stairlifts' => ['job-stairlift-straight', null], 'Curved Stairlifts' => ['job-stairlift-curved', null],
        'Outdoor Stairlifts and Step Lifts' => ['job-stairlift-outdoor', null], 'Seated Stairlifts' => ['job-stairlift-seated', 'Seated stairlift'],
        'Bath to Wet Room Conversions' => ['job-wetroom-bath', 'Bath to a wet room'], 'Shower to Wet Room Conversions' => ['job-wetroom-shower', 'Shower or shower tray to a wet room'],
        'Accessible Wet Rooms' => ['job-wetroom-accessible', null], 'Whole Bathroom Wet Rooms' => ['job-wetroom-whole', 'Whole bathroom'],
        'Downstairs Wet Rooms' => ['job-wetroom-downstairs', 'Downstairs toilet or utility room'], 'Waterproofing and Tiling' => ['job-wetroom-tiling', null],
    ];
    [$pictured, $listed] = collect($c['cards'])->partition(fn ($item) => isset($jobs[$item['title']]));
@endphp
<x-layout :title="$category->seo_title ?: $c['h1']" :description="$category->seo_description" :canonical="$category->url()" :schema="$schema" :has-form="true">
    <x-hero-quiz :base="$category->image ?: 'images/home-hero'" :alt="$heroAlt" :focus="$category->image ? (in_array($category->accent, ['stairlift', 'wetroom'], true) ? '50% 55%' : ($drain ? '60% 50%' : '65% 25%')) : '50% 40%'">
        <h1 class="text-sm font-bold uppercase tracking-widest !text-white/80 sm:text-base">{{ $c['h1'] }}</h1>
        <h2 class="mt-3 !text-[1.9rem] !text-white sm:!text-5xl">{{ $c['headline'] ?: $c['h1'] }}</h2>
        <p class="mt-4 hidden text-lg leading-8 text-white/85 sm:block">{{ $c['subheading'] }}</p>
        <x-ticks class="mt-4 max-sm:hidden justify-center !text-white lg:justify-start" :items="['Free to use', 'No obligation', 'Up to 3 quotes']" />
        <x-slot:quiz>
            <h2 class="!text-xl sm:!text-2xl mb-1">{{ $c['form_heading'] }}</h2>
            <x-enquiry-form :category="$category" />
        </x-slot:quiz>
    </x-hero-quiz>

    <x-reviews-band :testimonials="$testimonials" />

    <x-points :items="$c['points']" />

    <x-jobs :heading="$c['services_heading']" :intro="$c['intro']" :pictured="$pictured" :listed="$listed" :jobs="$jobs" :services="$services" :also="$c['also'] ?? null" :drain="$drain || ! in_array($category->accent, ['pest'], true)" />

    <x-coverage />

    <x-checks />

    <x-comparison>
        <a href="#quote" class="btn-accent !px-8">Get My Free Quotes <x-icon name="arrow" /></a>
    </x-comparison>

<x-steps :items="$c['steps']" :chips="$category->form['problems']">
        <a href="#quote" class="btn-accent !px-8">Get My Free Quotes <x-icon name="arrow" /></a>
    </x-steps>

    @if ($c['price_heading'] ?? null)
        <x-price :heading="$c['price_heading']" :text="$c['price_text']" :accent="$category->accent" />
    @endif

    <x-why :items="$c['why'] ?? []" heading="Why Choose Property Quote Deals?" />

    <x-checklist :accent="$category->accent" />

    <x-about-us />

    <x-faqs :faqs="$faqs" />

    <x-cta :eyebrow="$c['final_heading']" heading="Get Your Free Quote Today" :text="$c['final_text']" :cross-text="$c['cross_text']" :cross-category="$other">
        <a href="#quote" class="btn-navy !px-8">Get My Free Quotes <x-icon name="arrow" /></a>
    </x-cta>
</x-layout>
