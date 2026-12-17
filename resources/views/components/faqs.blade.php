@props(['faqs', 'heading' => 'Frequently Asked Questions', 'tone' => 'white', 'intro' => 'Quick answers before you ask for quotes.'])
@php($phone = \App\Models\Setting::get('phone'))
<section @class(['section', 'bg-mist' => $tone === 'mist'])>
    <div class="wrap">
        <div class="mx-auto mb-12 max-w-2xl text-center sm:mb-16">
            <h2 class="!text-3xl sm:!text-4xl">{{ $heading }}</h2>
            @if ($intro)<p class="mt-4 text-lg text-muted">{{ $intro }}</p>@endif
        </div>

        <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)] lg:gap-14">
            <div class="space-y-3 sm:space-y-4">
                @foreach ($faqs as $faq)
                    <details name="faq" class="group rounded-panel border border-line bg-white shadow-sm transition-colors open:border-navy/30 open:shadow-md">
                        <summary class="flex min-h-16 cursor-pointer list-none items-center justify-between gap-5 px-5 py-4 text-left text-base font-bold leading-snug text-navy sm:px-7 sm:py-5 sm:text-lg [&::-webkit-details-marker]:hidden">
                            <span>{{ $faq->question }}</span>
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full text-navy transition-transform duration-200 group-open:rotate-45" style="background: var(--accent-tint)" aria-hidden="true"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></span>
                        </summary>
                        <div class="px-5 pb-6 sm:px-7 sm:pb-7">
                            <p class="max-w-prose border-t border-line pt-5 text-base leading-7 text-muted sm:text-lg sm:leading-8">{{ $faq->answer }}</p>
                        </div>
                    </details>
                @endforeach
            </div>

            <aside class="rounded-panel bg-navy p-7 text-white sm:p-9 lg:sticky lg:top-28">
                <span class="flex size-14 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon name="chat" class="size-7" /></span>
                <p class="mt-6 font-display text-2xl font-extrabold">Still have a question?</p>
                <p class="mt-3 leading-7 text-white/80">If you can't find your answer here, send us a message and we'll reply by email.</p>
                <div class="mt-7 flex flex-col gap-3">
                    <a class="btn-accent" href="{{ \App\Support\Site::main('contact') }}">Contact Us <x-icon name="arrow" /></a>
                    @if ($phone)<a class="btn-ghost" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">Call {{ $phone }}</a>@endif
                </div>
            </aside>
        </div>
    </div>
</section>
