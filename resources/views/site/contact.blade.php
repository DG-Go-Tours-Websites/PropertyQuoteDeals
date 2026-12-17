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
        <div id="quote" class="mx-auto max-w-2xl" x-data="{ service: @js($chosen) }">
            <fieldset class="mb-8">
                <legend class="mb-3 font-display text-2xl font-bold text-navy">Which service do you need?</legend>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach ($categories as $c)<button type="button" class="btn-{{ $c->accent }} aria-pressed:ring-4 aria-pressed:ring-navy" @click="service = '{{ $c->slug }}'" :aria-pressed="service === '{{ $c->slug }}'">{{ $c->name }}</button>@endforeach
                </div>
            </fieldset>
            @foreach ($categories as $c)
                {{-- A template keeps only the chosen form on the page. --}}
                <template x-if="service === '{{ $c->slug }}'">
                    <div class="card" x-init="$nextTick(() => window.grecaptcha?.render && $el.querySelectorAll('.g-recaptcha:empty').forEach(el => grecaptcha.render(el, el.dataset)))">
                        <x-enquiry-form :category="$c" :prefix="$c->slug" />
                    </div>
                </template>
            @endforeach
        </div>
    </x-section>
</x-layout>
