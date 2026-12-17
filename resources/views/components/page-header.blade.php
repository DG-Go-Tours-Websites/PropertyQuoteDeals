@props(['title', 'crumbs' => []])
<div class="bg-navy text-white">
    <div class="wrap band">
        @if ($crumbs)<x-breadcrumbs :items="$crumbs" />@endif
        <h1 class="!text-white max-w-3xl">{{ $title }}</h1>
        @if (trim($slot))<div class="mt-4 max-w-2xl text-lg leading-8 text-white/85">{{ $slot }}</div>@endif
    </div>
</div>
