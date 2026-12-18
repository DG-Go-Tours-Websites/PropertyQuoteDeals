@php
    use App\Models\Setting;
    $phone = Setting::get('phone');
@endphp
<x-layout :title="($page->seo_title ?: 'About Property Quote Deals').' | Property Quote Deals'" :description="$page->seo_description ?: 'Property Quote Deals matches you with up to 3 independent local drain cleaning or pest control companies. Free to use, no obligation.'" :canonical="url()->current()">
    <x-page-header :title="$page->title" :crumbs="['Home' => url('/'), $page->title => url()->current()]">
        <p>Tell us what you need and we'll match you with local companies who can quote. Free to use, with no obligation.</p>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            @foreach ($categories as $c)<a class="btn-{{ $c->accent }}" href="{{ $c->url() }}#quote">{{ $c->content['quote_label'] }} <x-icon name="arrow" /></a>@endforeach
        </div>
    </x-page-header>

    {{-- Who we are + the facts at a glance --}}
    <x-section>
        <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:gap-16">
            <div>
                <h2 class="!text-3xl sm:!text-4xl">Who We Are</h2>
                <span class="mt-5 block h-1 w-12 rounded-full" style="background: var(--accent)"></span>
                <div class="prose-page mt-6 !text-lg">{!! \Illuminate\Support\Str::markdown($page->body ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
            </div>
            <aside class="card" style="background: var(--cream)">
                <h3 class="!text-xl">At a Glance</h3>
                <ul class="mt-4 divide-y divide-line">
                    @foreach ([['shield', 'Free to use', 'It costs nothing to ask for quotes.'], ['quotes', 'Up to 3 quotes', 'From local companies that cover your area.'], ['people', 'You choose', 'Pick one of the companies, or none.']] as [$icon, $title, $text])
                        <li class="flex items-start gap-4 py-4 first:pt-0 last:pb-0">
                            <span class="grid size-12 shrink-0 place-items-center rounded-2xl" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="$icon" class="size-6" /></span>
                            <div><p class="font-extrabold text-navy">{{ $title }}</p><p class="text-muted">{{ $text }}</p></div>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </x-section>

    {{-- Plain about who does what, so nobody mistakes the site for the company doing the work --}}
    <section class="section bg-mist">
        <div class="wrap max-w-5xl">
            <h2 class="text-center">What We Do, and What We Don't</h2>
            <p class="mx-auto mt-4 max-w-2xl text-center text-lg text-muted">We're a go-between. The work, the price and the booking are between you and the company you choose.</p>
            <div class="mt-10 grid gap-5 md:grid-cols-2">
                <div class="rounded-panel border border-line bg-white p-6 sm:p-8">
                    <h3 class="flex items-center gap-3 !text-xl"><span class="grid size-9 place-items-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon name="check" class="size-5" /></span>What we do</h3>
                    <ul class="mt-5 space-y-3 text-lg text-ink/85">
                        @foreach (['Ask a few quick questions about your problem and your property.', 'Send your request to up to 3 local companies that cover your area.', 'Let the companies contact you with their quotes.', 'Keep it free for you to use.'] as $line)
                            <li class="flex gap-3"><x-icon name="check" class="mt-1.5 size-5 text-drain" />{{ $line }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="rounded-panel border border-line bg-white p-6 sm:p-8">
                    <h3 class="flex items-center gap-3 !text-xl"><span class="grid size-9 place-items-center rounded-full bg-mist text-navy"><x-icon name="cross" class="size-5" /></span>What we don't do</h3>
                    <ul class="mt-5 space-y-3 text-lg text-ink/85">
                        @foreach (['Carry out the work ourselves. Independent local companies do that.', 'Set prices or availability. Each company sets its own.', 'Make you accept a quote. You can choose one, or none.', 'Share your request with more than the companies we match you with.'] as $line)
                            <li class="flex gap-3"><x-icon name="cross" class="mt-1.5 size-5 text-muted" />{{ $line }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <x-steps :items="[
        ['title' => 'Tell Us What You Need', 'text' => 'Pick your service and answer a few quick questions. It takes about 2 minutes.'],
        ['title' => 'We Match You With Local Companies', 'text' => 'We send your request to up to 3 local companies that cover your area.'],
        ['title' => 'Compare and Choose', 'text' => 'The companies contact you with their quotes. Pick one, or none.'],
    ]" />

    <x-about-us />

    <x-faqs :faqs="$faqs" />

    <x-cta eyebrow="Ready to Start?" heading="Get Your Free Quotes Today" text="Pick a service and tell us what you need. It takes about 2 minutes.">
        @foreach ($categories as $c)<a class="btn-navy" href="{{ $c->url() }}#quote">{{ $c->content['quote_label'] }} <x-icon name="arrow" /></a>@endforeach
    </x-cta>
</x-layout>
