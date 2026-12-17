@props(['dark' => false])
<span {{ $attributes->class(['inline-flex items-center gap-2.5']) }}>
    <svg class="size-10 shrink-0 sm:size-12" viewBox="0 0 48 48" fill="none" aria-hidden="true">
        <path d="M4 22 24 5l20 17M10 20v22h28V20" style="stroke: var(--logo)" stroke-width="5" stroke-linejoin="round" stroke-linecap="round"/>
        <circle cx="24" cy="31" r="5" style="fill: var(--logo)"/>
    </svg>
    <span @class(['font-display text-lg font-extrabold leading-[1.05] tracking-tight sm:text-xl', 'text-white' => $dark, 'text-navy' => ! $dark])>Property<br>QuoteDeals</span>
</span>
