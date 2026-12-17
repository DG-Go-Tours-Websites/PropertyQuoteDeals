{{-- "Who's behind it". Hidden until Settings has both a name and a short text. The photo is optional. --}}
@php
    $name = \App\Models\Setting::get('about_name');
    $text = \App\Models\Setting::get('about_text');
    $photo = \App\Models\Setting::get('about_photo');
    $phone = \App\Models\Setting::get('phone');
@endphp
@if ($name && $text)
    <section class="section">
        <div class="wrap flex max-w-4xl flex-col items-center gap-8 text-center md:flex-row md:text-left">
            @if ($photo)<div class="size-48 shrink-0 overflow-hidden rounded-full"><x-picture :base="$photo" :alt="$name" sizes="12rem" class="size-full object-cover" /></div>@endif
            <div>
                <h2>Who's Behind Property Quote Deals</h2>
                <p class="mt-5 whitespace-pre-line leading-8 text-muted">{{ $text }}</p>
                <p class="mt-4 font-bold text-navy">{{ $name }}</p>
                @if ($phone)<a class="inline-block py-2 font-bold text-navy underline underline-offset-4" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">{{ $phone }}</a>@endif
            </div>
        </div>
    </section>
@endif
