@props(['items', 'heading' => 'How It Works', 'chips' => [], 'intro' => 'One short form. You stay in charge of who you hire.'])
{{-- Given chips, each card draws what happens at that step. Without them it shows an icon.
     The drawings are decoration: no company names, prices or ratings. --}}
<section class="section" style="background: var(--cream)">
    <div class="wrap">
        <div class="text-center">
            <h2>{{ $heading }}</h2>
            @if ($chips)<p class="mt-4 text-lg text-muted">{{ $intro }}</p>@endif
        </div>
        <ol class="rail mt-7 sm:mx-auto sm:mt-12 sm:max-w-md sm:gap-6 md:max-w-none md:grid-cols-3 lg:gap-8">
            @foreach ($items as $i => $item)
                <li class="flex flex-col overflow-hidden rounded-panel bg-white shadow-[0_24px_50px_-28px_rgb(27_31_49/0.4)]">
                    <div class="flex h-52 items-center justify-center px-5" style="background: var(--accent-tint)" aria-hidden="true">
                        @if (! $chips)
                            <span class="flex size-24 items-center justify-center rounded-full bg-white text-navy shadow-md"><x-icon :name="['form', 'people', 'quotes'][$i] ?? 'check'" class="size-11" /></span>
                        @elseif ($i === 0)
                            <div class="w-full max-w-60 rounded-ui bg-white p-4 shadow-lg">
                                <div class="mb-3 h-1.5 overflow-hidden rounded-full bg-line"><div class="h-full w-1/4 rounded-full" style="background: var(--accent)"></div></div>
                                <div class="grid grid-cols-2 gap-2 text-center text-xs font-semibold leading-tight text-navy">
                                    @foreach (array_slice($chips, 0, 4) as $n => $chip)
                                        <span @class(['flex min-h-11 items-center justify-center rounded-ui border px-1.5', 'border-navy bg-navy text-white' => $n === 0, 'border-line' => $n !== 0])>{{ $chip }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @elseif ($i === 1)
                            <ul class="w-full max-w-60 space-y-2.5">
                                @foreach (range(1, 3) as $n)
                                    <li class="flex items-center gap-3 rounded-ui bg-white p-2.5 shadow-lg">
                                        <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-mist text-navy"><x-icon name="home" class="size-5" /></span>
                                        <span class="flex-1 text-xs font-semibold text-navy">Local company {{ $n }}</span>
                                        <span class="flex size-6 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon class="size-3.5" /></span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="grid w-full max-w-60 grid-cols-3 items-center gap-2.5">
                                @foreach (['A', 'B', 'C'] as $n => $letter)
                                    <div @class(['relative rounded-ui bg-white p-2.5 shadow-lg', 'py-6 ring-3 ring-navy' => $n === 1])>
                                        <p class="text-center text-xs font-bold text-navy">Quote {{ $letter }}</p>
                                        <span class="mx-auto mt-3 block h-2 w-full rounded-full bg-line"></span>
                                        <span class="mx-auto mt-2 block h-2 w-3/4 rounded-full bg-line"></span>
                                        <span class="mx-auto mt-2 block h-2 w-1/2 rounded-full bg-line"></span>
                                        @if ($n === 1)<span class="absolute -bottom-3 left-1/2 flex size-7 -translate-x-1/2 items-center justify-center rounded-full ring-3 ring-white" style="background: var(--accent); color: var(--accent-ink)"><x-icon class="size-4" /></span>@endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col items-start p-6">
                        <span class="rounded-full px-3 py-1 text-xs font-extrabold uppercase tracking-wide" style="background: var(--accent); color: var(--accent-ink)">Step {{ $i + 1 }}</span>
                        <h3 class="mt-4">{{ $item['title'] }}</h3>
                        <p class="mt-2 leading-7 text-muted">{{ $item['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
        @if (trim($slot))<div class="mt-12 text-center">{{ $slot }}</div>@endif
    </div>
</section>
