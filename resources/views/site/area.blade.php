@php
    $current = app(\App\Support\Site::class)->category();
    $heading = ($current ? $current->name : 'Property').' Quotes in '.$area->name;
@endphp
<x-layout :title="$area->seo_title ?: $heading" :description="$area->seo_description ?: $area->intro" :has-form="(bool) $current">
    <x-page-header :title="$heading" :crumbs="['Home' => url('/'), 'Areas' => url('/areas'), $area->name => url('/areas/'.$area->slug)]">{{ $area->intro }}</x-page-header>
    <x-section>
        <div class="prose-page whitespace-pre-line">{{ $area->body }}</div>
    </x-section>
    @if ($current)
        <x-section :heading="$current->content['form_heading']" tone="mist">
            <div id="quote" class="card max-w-2xl"><x-enquiry-form :category="$current" /></div>
        </x-section>
    @else
        <x-section heading="What do you need help with?" tone="mist">
            <div class="flex flex-col gap-3 sm:flex-row">@foreach (\App\Models\Category::published()->get() as $c)<a class="btn-{{ $c->accent }}" href="{{ $c->url() }}#quote">{{ $c->content['quote_label'] }}</a>@endforeach</div>
        </x-section>
    @endif
</x-layout>
