@props(['items'])
{{-- Free to use / Up to 3 quotes / Local to you, then a prompt to start the form. --}}
<section class="band" style="background: var(--cream)">
    <div class="wrap">
        <ul class="grid gap-5 text-center sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($items as $item)
                <li class="rounded-ui bg-white p-5 shadow-sm">
                    <h3 class="!text-lg">{{ $item['title'] }}</h3>
                    <p class="mt-1 text-sm leading-6 text-muted">{{ $item['text'] }}</p>
                </li>
            @endforeach
            <li class="flex flex-col items-center justify-center gap-2 rounded-ui bg-navy p-5 text-white">
                <h3 class="!text-lg !text-white">Get a Free Quote</h3>
                <a href="#quote" class="btn-accent">Get My Free Quote <x-icon name="arrow" /></a>
            </li>
        </ul>
    </div>
</section>
