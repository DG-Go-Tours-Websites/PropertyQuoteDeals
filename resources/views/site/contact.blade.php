@php
    use App\Models\Setting;
    // After a failed submission, reopen the form the visitor was using.
    $chosen = $categories->first(fn ($c) => in_array(old('problem'), $c->form['problems'], true))?->slug;
@endphp
<x-layout title="Contact Us | Property Quote Deals" description="Contact Property Quote Deals or request free quotes from local drain cleaning and pest control companies." :has-form="true">
    <x-page-header title="Contact Us" :crumbs="['Home' => url('/'), 'Contact' => url('/contact')]">
        @if (Setting::get('phone') || Setting::get('email') || Setting::get('address'))
            <ul class="space-y-1">
                @if (Setting::get('phone'))<li>Phone: <a class="underline" href="tel:{{ preg_replace('/[^\d+]/', '', Setting::get('phone')) }}">{{ Setting::get('phone') }}</a></li>@endif
                @if (Setting::get('email'))<li>Email: <a class="underline" href="mailto:{{ Setting::get('email') }}">{{ Setting::get('email') }}</a></li>@endif
                @if (Setting::get('address'))<li class="whitespace-pre-line">{{ Setting::get('address') }}</li>@endif
            </ul>
        @endif
    </x-page-header>
    <x-section>
        <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,7fr)_minmax(0,5fr)] lg:gap-14">
            <div id="quote" x-data="{ service: @js($chosen) }">
                <fieldset class="mb-8">
                    <legend class="mb-1 font-display text-2xl font-bold text-navy">Which service do you need?</legend>
                    <p class="mb-3 text-muted">Pick one, then fill in the short form. It takes about 2 minutes.</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        @foreach ($categories as $c)<button type="button" class="btn-{{ $c->accent }} aria-pressed:ring-4 aria-pressed:ring-navy" @click="service = '{{ $c->slug }}'" :aria-pressed="service === '{{ $c->slug }}'">{{ $c->name }}</button>@endforeach
                    </div>
                </fieldset>
                <div x-show="!service" class="rounded-panel border-2 border-dashed border-line bg-mist/60 p-8 text-center">
                    <span class="mx-auto grid size-12 place-items-center rounded-full bg-white text-navy shadow-sm"><x-icon name="form" class="size-6" /></span>
                    <p class="mt-3 font-extrabold text-navy">Choose a service to open the form</p>
                    <p class="mt-1 text-muted">It's free, with no obligation, and takes about 2 minutes.</p>
                </div>
                @foreach ($categories as $c)
                    {{-- A template keeps only the chosen form on the page. --}}
                    <template x-if="service === '{{ $c->slug }}'">
                        <div class="card" x-init="$nextTick(() => window.grecaptcha?.render && $el.querySelectorAll('.g-recaptcha:empty').forEach(el => grecaptcha.render(el, el.dataset)))">
                            <x-enquiry-form :category="$c" :prefix="$c->slug" />
                        </div>
                    </template>
                @endforeach
            </div>

            <aside class="space-y-5 lg:sticky lg:top-28">
                <div class="card" style="background: var(--cream)">
                    <h2 class="!text-xl">What Happens Next</h2>
                    <ol class="mt-5 space-y-5">
                        @foreach ([['Tell us what you need', 'Answer a few quick questions about the problem and your property.'], ['We match you', 'Your request goes to up to 3 local companies that cover your area.'], ['Compare and choose', 'The companies contact you with their quotes. Pick one, or none.']] as $i => [$title, $text])
                            <li class="flex gap-4">
                                <span class="grid size-9 shrink-0 place-items-center rounded-full text-sm font-extrabold" style="background: var(--accent); color: var(--accent-ink)">{{ $i + 1 }}</span>
                                <div><p class="font-extrabold text-navy">{{ $title }}</p><p class="text-muted">{{ $text }}</p></div>
                            </li>
                        @endforeach
                    </ol>
                    @if ($wait = Setting::get('response_time'))<p class="mt-5 border-t border-line pt-4 text-sm font-semibold text-navy">{{ $wait }}</p>@endif
                </div>

                <ul class="grid gap-3">
                    @foreach ([['shield', 'Free to use', 'No obligation to accept a quote.'], ['quotes', 'Up to 3 quotes', 'To compare side by side.'], ['pin', 'Local companies', 'That cover your area.']] as [$icon, $title, $text])
                        <li class="flex items-center gap-4 rounded-panel border border-line bg-white p-4">
                            <span class="grid size-11 shrink-0 place-items-center rounded-xl" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="$icon" class="size-6" /></span>
                            <p class="leading-snug"><span class="font-extrabold text-navy">{{ $title }}.</span> <span class="text-muted">{{ $text }}</span></p>
                        </li>
                    @endforeach
                </ul>

                @if (Setting::get('phone') || Setting::get('email'))
                    <div class="card">
                        <h2 class="!text-xl">Prefer to Talk First?</h2>
                        <div class="mt-4 grid gap-3">
                            @if (Setting::get('phone'))<a class="btn-outline justify-start" href="tel:{{ preg_replace('/[^\d+]/', '', Setting::get('phone')) }}"><x-icon name="phone" /> {{ Setting::get('phone') }}</a>@endif
                            @if (Setting::get('email'))<a class="btn-outline justify-start break-all" href="mailto:{{ Setting::get('email') }}"><x-icon name="chat" /> {{ Setting::get('email') }}</a>@endif
                        </div>
                    </div>
                @endif
            </aside>
        </div>
    </x-section>

    <x-faqs :faqs="$faqs" tone="mist" />
</x-layout>
