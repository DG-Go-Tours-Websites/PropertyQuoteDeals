@props(['base', 'alt' => '', 'sizes' => '100vw', 'eager' => false, 'width' => 960, 'height' => 640])
<img src="{{ asset($base.'-960.webp') }}"
     srcset="{{ asset($base.'-480.webp') }} 480w, {{ asset($base.'-960.webp') }} 960w, {{ asset($base.'-1600.webp') }} 1600w"
     sizes="{{ $sizes }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
     @if ($eager) fetchpriority="high" @else loading="lazy" @endif decoding="async" {{ $attributes }}>
