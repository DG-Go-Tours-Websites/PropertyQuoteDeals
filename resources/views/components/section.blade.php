@props(['heading' => null, 'intro' => null, 'tone' => 'white', 'id' => null])
<section @if ($id) id="{{ $id }}" @endif {{ $attributes->class(['section', 'bg-mist' => $tone === 'mist']) }}>
    <div class="wrap">
        @if ($heading)<h2 class="mb-3">{{ $heading }}</h2>@endif
        @if ($intro)<p class="mb-6 max-w-2xl text-muted">{{ $intro }}</p>@endif
        <div class="@if ($heading) mt-6 @endif">{{ $slot }}</div>
    </div>
</section>
