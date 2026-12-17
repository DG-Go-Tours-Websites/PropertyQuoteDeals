@props(['items'])
<nav aria-label="Breadcrumb" class="mb-4 text-sm opacity-80">
    <ol class="flex flex-wrap gap-2">
        @foreach ($items as $label => $href)
            <li>@if ($loop->last)<span aria-current="page">{{ $label }}</span>@else<a class="underline" href="{{ $href }}">{{ $label }}</a> <span aria-hidden="true">/</span>@endif</li>
        @endforeach
    </ol>
</nav>
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect($items)->keys()->map(fn ($label, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $label, 'item' => $items[$label]])->all()], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
