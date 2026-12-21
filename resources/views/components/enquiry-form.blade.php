@props(['category', 'service' => null, 'prefix' => 'quote'])
@php
    $form = $category->form;
    $marketing = \App\Models\Setting::get('marketing_consent_text');
    $siteKey = config('site.recaptcha.site_key');
    $questions = collect($form['questions'] ?? []);
    [$chipQuestions, $otherQuestions] = $questions->partition(fn ($q) => $q['type'] === 'chips');
    [$neededQuestions, $extraQuestions] = $otherQuestions->partition(fn ($q) => $q['required']);

    // One short question group per step; the list also tells us which step holds an error.
    $steps = array_filter([
        'problem' => ['problem'],
        'where' => $chipQuestions->map(fn ($q) => 'answers.'.$q['key'])->values()->all(),
        'property' => ['property_type', 'urgency'],
        'location' => ['town', ...$neededQuestions->map(fn ($q) => 'answers.'.$q['key'])->values()->all()],
        'contact' => [],
    ], fn ($keys, $name) => $keys || $name === 'contact', ARRAY_FILTER_USE_BOTH);
    $names = array_keys($steps);
    $total = count($names);
    $number = array_flip($names);
    $start = 1;
    if ($errors->any()) {
        $start = $total;
        foreach (array_values($steps) as $i => $keys) {
            if ($keys && $errors->hasAny($keys)) { $start = $i + 1; break; }
        }
    }
    $panel = fn (string $name) => $number[$name] + 1;
@endphp
<form method="post" action="{{ url('/enquiry/'.$category->slug) }}" enctype="multipart/form-data" class="@container theme-{{ $category->accent }} scroll-mt-28" x-data="stepForm({{ $start }}, {{ $total }}, '{{ $category->slug }}')" @keydown.enter="enter($event)" @submit="sending = true" @if ($prefix === 'quote') @pick-problem.window="choose($event.detail)" @endif>
    @csrf
    <input type="hidden" name="page_url" value="{{ url()->full() }}">
    <input type="hidden" name="attr_first">
    <input type="hidden" name="attr_last">
    @if ($service)<input type="hidden" name="service_id" value="{{ $service->id }}">@endif
    <div class="hidden" aria-hidden="true"><label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

    <p class="text-sm font-medium text-muted">Free · No obligation · About 2 minutes</p>

    <div class="my-4 hidden [.js_&]:block">
        <p class="mb-1.5 text-xs font-semibold text-navy" aria-live="polite">Step <span x-text="step">{{ $start }}</span> of {{ $total }}</p>
        <div class="h-2 overflow-hidden rounded-full bg-line"><div class="h-full rounded-full transition-[width] duration-300" style="background: var(--accent); width: {{ round($start / $total * 100) }}%" :style="`background: var(--accent); width: ${step / {{ $total }} * 100}%`"></div></div>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-ui border border-danger bg-red-50 p-4" role="alert" tabindex="-1">
            <p class="font-semibold text-danger">Please check the form:</p>
            <ul class="mt-1 list-disc pl-5 text-sm text-danger">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    @foreach ($names as $i => $name)
        @php($n = $i + 1)
        <div data-step="{{ $n }}" data-name="{{ $name }}" tabindex="-1" @class(['mt-5 space-y-4 outline-none [.js_&]:mt-0', 'is-active' => $start === $n]) :class="{ 'is-active': step === {{ $n }} }">
            @if ($name === 'problem')
                @if ($prefix === 'quote')
                    <x-quiz-choices :legend="$form['problem_label']" :options="$form['problems']" :theme="$category->accent" />
                @else
                    <x-choices :legend="$form['problem_label']" name="problem" :options="$form['problems']" />
                @endif
            @elseif ($name === 'where')
                @foreach ($chipQuestions as $q)
                    <x-choices :legend="$q['label']" :name="'answers['.$q['key'].']'" :options="$q['options']" :required="$q['required']" />
                @endforeach
            @elseif ($name === 'property')
                <x-choices :legend="$form['property_label'] ?? 'Type of property'" name="property_type" :options="$form['property_types']" />
                <x-choices legend="How urgent is it?" name="urgency" :options="$form['urgencies']" />
                @if ($form['safety_note'] ?? null)<p class="rounded-ui bg-mist p-3 text-sm font-medium">{{ $form['safety_note'] }}</p>@endif
            @elseif ($name === 'location')
                <fieldset class="grid gap-4">
                    <legend class="label !mb-3 !text-base">Where is the property?</legend>
                    <x-field label="Town or area" name="town" :id="$prefix.'-town'" required autocomplete="address-level2" />
                </fieldset>
                @foreach ($neededQuestions as $q)
                    <x-field :label="$q['label']" :name="'answers['.$q['key'].']'" :id="$prefix.'-'.$q['key']" required :options="$q['type'] === 'select' ? $q['options'] : null" />
                @endforeach
            @else
                <fieldset class="grid gap-4 @sm:grid-cols-2">
                    <legend class="label !mb-3 !text-base @sm:col-span-2">Where should the quotes go?</legend>
                    <x-field label="First name" name="first_name" :id="$prefix.'-name'" required autocomplete="given-name" />
                    <x-field label="Last name" name="last_name" :id="$prefix.'-last-name'" required autocomplete="family-name" />
                    <x-field label="Email address" name="email" type="email" :id="$prefix.'-email'" autocomplete="email" />
                    <x-field label="Phone number" name="phone" type="tel" :id="$prefix.'-phone'" required autocomplete="tel" />
                    <x-field label="County" name="county" :id="$prefix.'-county'" :options="\App\Http\Requests\EnquiryRequest::COUNTIES" required />
                    <x-field label="Eircode" name="eircode" :id="$prefix.'-eircode'" autocomplete="postal-code" />
                </fieldset>

                {{-- Optional questions stay folded away so the last step looks short. --}}
                <details class="rounded-ui border border-line" @if ($errors->hasAny(['best_time', 'details', 'photos', 'photos.*'])) open @endif>
                    <summary class="flex min-h-11 cursor-pointer items-center px-3.5 text-sm font-semibold text-navy">+ Add photos or more detail (optional)</summary>
                    <div class="grid gap-4 p-3.5 pt-1">
                        <x-field label="Best time to call" name="best_time" :id="$prefix.'-time'" :options="\App\Http\Requests\EnquiryRequest::BEST_TIMES" />
                        @foreach ($extraQuestions as $q)
                            <x-field :label="$q['label']" :name="'answers['.$q['key'].']'" :id="$prefix.'-'.$q['key']" :options="$q['type'] === 'select' ? $q['options'] : null" />
                        @endforeach
                        <x-field label="Anything else we should tell the companies?" name="details" :id="$prefix.'-details'" type="textarea" />
                        <div>
                            <label class="label" for="{{ $prefix }}-photos">Photos <span class="font-normal text-muted">(up to 3, 5 MB each)</span></label>
                            <input class="input text-sm file:mr-3 file:rounded-md file:border-0 file:bg-mist file:px-3 file:py-1.5 file:font-semibold" type="file" id="{{ $prefix }}-photos" name="photos[]" multiple accept="image/jpeg,image/png,image/webp">
                            @error('photos')<p class="error">{{ $message }}</p>@enderror
                            @error('photos.*')<p class="error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </details>

                <div class="space-y-3">
                    <label class="flex gap-3 text-sm">
                        <input type="checkbox" name="consent" value="1" required class="mt-0.5 size-5 shrink-0 accent-navy" @checked(old('consent'))>
                        <span>{!! str_replace('Privacy Policy', '<a class="underline font-semibold" target="_blank" href="'.e(\App\Support\Site::main('privacy-policy')).'">Privacy Policy</a>', e($form['consent'])) !!} <span class="text-danger">*</span></span>
                    </label>
                    @error('consent')<p class="error">{{ $message }}</p>@enderror
                    @if ($marketing)
                        <label class="flex gap-3 text-sm"><input type="checkbox" name="marketing_consent" value="1" class="mt-0.5 size-5 shrink-0 accent-navy" @checked(old('marketing_consent'))><span>{{ $marketing }} (optional)</span></label>
                    @endif
                </div>

                <div>
                    @if ($siteKey)
                        <div class="g-recaptcha min-h-[78px] origin-top-left max-[359px]:scale-[.88]" data-sitekey="{{ $siteKey }}"></div>
                        <noscript><p class="error">Please turn on JavaScript to send this form.</p></noscript>
                    @else
                        <p class="error">The form is not available yet. Please contact us instead.</p>
                    @endif
                    @error('g-recaptcha-response')<p class="error">{{ $message }}</p>@enderror
                </div>
            @endif

            @if ($name === 'contact')
                <div class="flex gap-3">
                    <button type="button" class="btn-outline !px-4 hidden [.js_&]:inline-flex" @click="back()">Back</button>
                    <button type="submit" class="btn-accent flex-1 !text-lg" :disabled="sending"><span x-text="sending ? 'Sending…' : 'Get My Free Quotes'">Get My Free Quotes</span></button>
                </div>
                <p class="text-center text-xs text-muted">Free, with no obligation. Your details go to no more than 3 local companies.</p>
                @if ($wait = \App\Models\Setting::get('response_time'))<p class="text-center text-sm font-semibold text-navy">{{ $wait }}</p>@endif
            @else
                <div class="hidden gap-3 [.js_&]:flex">
                    @if ($n > 1)<button type="button" class="btn-outline !px-4" @click="back()">Back</button>@endif
                    <button type="button" class="btn-accent flex-1" data-next @click="next()">Continue <x-icon name="arrow" /></button>
                </div>
            @endif
        </div>
    @endforeach
</form>
