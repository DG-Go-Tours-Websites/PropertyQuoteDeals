@props(['label', 'name', 'id', 'required' => false, 'type' => 'text', 'options' => null])
@php($key = str_replace(['[', ']'], ['.', ''], $name))
<div {{ $attributes->only('class') }}>
    <label class="label" for="{{ $id }}">{{ $label }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@else<span class="font-normal text-muted">(optional)</span>@endif</label>
    @if ($options !== null)
        <select class="input" id="{{ $id }}" name="{{ $name }}" @required($required) @error($key) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
            <option value="">Choose…</option>
            @foreach ($options as $option)<option @selected(old($key) === $option)>{{ $option }}</option>@endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea class="input" id="{{ $id }}" name="{{ $name }}" rows="3" maxlength="2000">{{ old($key) }}</textarea>
    @else
        <input class="input" id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($key) }}" @required($required) {{ $attributes->except('class') }} @error($key) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror>
    @endif
    @error($key)<p class="error" id="{{ $id }}-error">{{ $message }}</p>@enderror
</div>
