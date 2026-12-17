@props(['legend', 'name', 'options', 'required' => true])
@php($key = str_replace(['[', ']'], ['.', ''], $name))
<fieldset>
    <legend class="label !mb-2.5 !text-base">{{ $legend }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif</legend>
    <div @class(['grid gap-2', 'grid-cols-3 sm:grid-cols-2' => count($options) > 11, 'grid-cols-2' => count($options) <= 11])>
        @foreach ($options as $option)
            <label class="chip" @pointerdown="tapped = true"><input class="sr-only" type="radio" name="{{ $name }}" value="{{ $option }}" @required($required) @checked(old($key) === $option) @change="picked()"> {{ $option }}</label>
        @endforeach
    </div>
    @error($key)<p class="error">{{ $message }}</p>@enderror
</fieldset>
