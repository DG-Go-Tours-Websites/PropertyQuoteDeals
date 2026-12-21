{{-- First quiz question: picture tiles for the common jobs, everything else behind "Something else". --}}
@props(['legend', 'options', 'theme'])
@php
    // Form answer => [photo, short label]
    $tiles = in_array($theme, ['stairlift', 'wetroom'], true) ? [] : array_filter($theme === 'drain' ? [
        'Blocked sink, bath or shower' => ['plughole', 'Sink or bath'],
        'Blocked outside drain or gully' => ['drain-grate', 'Outside drain'],
        'CCTV drain survey' => ['rain-drain', 'CCTV survey'],
        'Drain repair or relining' => ['pipework', 'Repair'],
        'Septic tank' => ['septic', 'Septic tank'],
        'Grease trap (business)' => ['kitchen', 'Grease trap'],
    ] : [
        'Rats' => ['pest-rat', 'Rats'],
        'Wasps' => ['pest-wasp', 'Wasps'],
        'Ants' => ['pest-ant', 'Ants'],
        'Bed bugs' => ['pest-bedbug', 'Bed bugs'],
        'Cockroaches' => ['pest-cockroach', 'Cockroaches'],
        'Mice' => ['pest-rat', 'Mice'],
    ], fn ($value) => in_array($value, $options, true), ARRAY_FILTER_USE_KEY);
    $others = array_values(array_diff($options, array_keys($tiles)));
    $plain = ! $tiles;
@endphp
<fieldset>
    <legend class="label !mb-3 !text-lg">{{ $legend }} <span class="text-danger" aria-hidden="true">*</span></legend>
    <div @class(['grid grid-cols-3 gap-2', 'hidden' => $plain])>
        @foreach ($tiles as $value => [$photo, $label])
            <label class="tile" @pointerdown="tapped = true">
                <input class="sr-only" type="radio" name="problem" value="{{ $value }}" required @checked(old('problem') === $value) @change="picked()">
                <x-picture :base="'images/'.$photo" alt="" sizes="8rem" :eager="true" class="aspect-[4/3] w-full object-cover" />
                <span class="block px-1 py-2 text-center text-xs font-bold leading-tight sm:text-sm">{{ $label }}</span>
            </label>
        @endforeach
    </div>
    @if ($others && $plain)
        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
            @foreach ($others as $option)
                <label class="chip" @pointerdown="tapped = true"><input class="sr-only" type="radio" name="problem" value="{{ $option }}" required @checked(old('problem') === $option) @change="picked()"> {{ $option }}</label>
            @endforeach
        </div>
    @elseif ($others)
        <details class="mt-2" @if (in_array(old('problem'), $others, true)) open @endif>
            <summary class="flex min-h-11 cursor-pointer items-center justify-center rounded-ui border border-dashed border-[#b9bdc9] text-sm font-semibold text-navy">Something else</summary>
            <div class="mt-2 grid grid-cols-2 gap-2">
                @foreach ($others as $option)
                    <label class="chip" @pointerdown="tapped = true"><input class="sr-only" type="radio" name="problem" value="{{ $option }}" required @checked(old('problem') === $option) @change="picked()"> {{ $option }}</label>
                @endforeach
            </div>
        </details>
    @endif
    @error('problem')<p class="error">{{ $message }}</p>@enderror
</fieldset>
