@props(['name' => 'check'])
<svg {{ $attributes->merge(['class' => 'size-5 shrink-0']) }} fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
    @switch($name)
        @case('cross')<path d="M6 6l12 12M18 6 6 18"/>@break
        @case('warning')<path d="M12 3 2 20h20zM12 10v5M12 17.5v.5"/>@break
        @case('clock')<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>@break
        @case('plus')<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>@break
        @case('repeat')<path d="M17 3l4 4-4 4M3 11V9a2 2 0 0 1 2-2h16M7 21l-4-4 4-4M21 13v2a2 2 0 0 1-2 2H3"/>@break
        @case('arrow')<path d="M5 12h14M13 6l6 6-6 6"/>@break
        @case('chevron')<path d="m9 5 7 7-7 7"/>@break
        @case('shield')<path d="M12 3 4 6v6c0 5 3.5 7.8 8 9 4.500-1.2 8-4 8-9V6zM8.500 12l2.500 2.500 4.500-5"/>@break
        @case('quotes')<path d="M6 3h9l4 4v14H6zM9 12h7M9 16h7M9 8h3"/>@break
        @case('home')<path d="M3 11 12 3l9 8M5 10v11h14V10M10 21v-6h4v6"/>@break
        @case('pin')<path d="M12 21s-7-6.200-7-11.500a7 7 0 0 1 14 0C19 14.800 12 21 12 21z"/><circle cx="12" cy="9.500" r="2.500"/>@break
        @case('form')<path d="M4 5h16v11H4zM2 19h20"/>@break
        @case('people')<circle cx="9" cy="8" r="3.500"/><path d="M3 20c0-3.500 2.700-6 6-6s6 2.500 6 6M16 5a3.500 3.500 0 0 1 0 6.500M18 14c2 .8 3 3 3 6"/>@break
        @case('phone')<path d="M5 4h4l2 5-2.500 1.500a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>@break
        @case('stairs')<path d="M3 20h5v-4h4v-4h4V8h5M3 20h18"/><circle cx="6" cy="9" r="1.700"/><path d="M6 11v3"/>@break
        @case('shower')<path d="M5 20V8a4 4 0 0 1 4-4h2M11 4a6 6 0 0 1 6 6H8a6 6 0 0 1 3-6M9 14v.01M12 15v.01M15 14v.01M10.500 18v.01M13.500 18v.01"/>@break
        @case('chat')<path d="M4 5h16v11H9l-5 4z"/>@break
        @default<path d="m5 13 4 4L19 7"/>
    @endswitch
</svg>
