@props(['dark' => false])
<img src="{{ asset($dark ? 'images/logo-light.webp' : 'images/logo.webp') }}" alt="" width="300" height="80" {{ $attributes->class(['h-12 w-auto sm:h-16']) }}>
