@props(['items'])
{{-- Slim trust bar under the hero: icon, bold title, one short line. Three across on wider screens, a tight list on phones. --}}
<section class="border-b border-line bg-white">
    <ul class="wrap grid divide-y divide-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        @foreach ($items as $i => $item)
            <li class="flex items-center gap-4 py-4 sm:px-6 sm:py-7 sm:first:pl-0 sm:last:pr-0">
                <span class="flex size-12 shrink-0 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon :name="['shield', 'quotes', 'pin'][$i] ?? 'check'" class="size-6" /></span>
                <div>
                    <h3 class="!text-base font-extrabold leading-tight sm:!text-lg">{{ $item['title'] }}</h3>
                    <p class="mt-0.5 text-sm leading-5 text-muted">{{ $item['text'] }}</p>
                </div>
            </li>
        @endforeach
    </ul>
</section>
