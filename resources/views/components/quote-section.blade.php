@props(['category', 'service' => null])
<section class="py-14 sm:py-28 lg:py-32">
    <div class="wrap grid items-start gap-10 lg:grid-cols-[1fr_1.35fr] lg:gap-14">
        <div class="hidden lg:block">
            <h2>One short form.<br>Up to 3 quotes.</h2>
            <ul class="mt-8 space-y-5">
                @foreach (['form' => ['Answer a few quick questions', 'Most are a single tap.'], 'people' => ['We pass it to up to 3 local companies', 'No more than three get your details.'], 'quotes' => ['Compare and decide', 'Pick one, or none. It costs you nothing to ask.']] as $icon => [$title, $text])
                    <li class="flex gap-4">
                        <span class="flex size-12 shrink-0 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="$icon" class="size-6" /></span>
                        <p><strong class="block text-navy">{{ $title }}</strong><span class="text-muted">{{ $text }}</span></p>
                    </li>
                @endforeach
            </ul>
        </div>
        <div id="quote" class="mx-auto w-full max-w-2xl scroll-mt-28 rounded-panel border-t-8 bg-white p-5 shadow-[0_20px_60px_-20px_rgb(27_31_49/0.35)] sm:p-8" style="border-color: var(--accent)">
            <h2 class="!text-2xl sm:!text-3xl mb-1">{{ $category->content['form_heading'] }}</h2>
            <x-enquiry-form :category="$category" :service="$service" />
        </div>
    </div>
</section>
