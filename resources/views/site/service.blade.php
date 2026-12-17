@php
    $url = $category->url('/services/'.$service->slug);
    $schema = [['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $service->name, 'description' => $service->summary, 'areaServed' => 'IE', 'url' => $url]];
    if ($faqs->isNotEmpty()) {
        $schema[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->all()];
    }
@endphp
<x-layout :title="$service->seo_title ?: $service->name" :description="$service->seo_description ?: $service->summary" :canonical="$url" :image="$service->image" :schema="$schema" :noindex="$preview" :has-form="true">
    @if ($preview)<p class="bg-pest p-2 text-center text-sm font-semibold text-navy">Draft preview. This page is not published.</p>@endif
    <x-hero :base="$service->image ?: $category->image" :alt="$service->image_alt ?: $service->name">
        <x-breadcrumbs :items="['Home' => $category->url(), 'Services' => $category->url('/services'), $service->name => $url]" />
        <h1>{{ $service->name }}</h1>
        <p class="mt-4 text-lg leading-8 text-muted">{{ $service->summary }}</p>
        <a href="#quote" class="btn-accent mt-6 self-start">Get My Free Quotes <x-icon name="arrow" /></a>
        @if ($phone = \App\Models\Setting::get('phone'))<a class="btn-outline mt-3 self-start" href="tel:{{ preg_replace('/[^\d+]/', '', $phone) }}">Call {{ $phone }}</a>@endif
    </x-hero>
    <x-quote-section :category="$category" :service="$service" />

    <section class="section">
        <div class="wrap">
            <p class="prose-page whitespace-pre-line">{{ $service->body }}</p>
            <div class="mt-12 grid gap-x-12 md:grid-cols-2">
                @foreach (['signs' => 'Common signs', 'problems' => 'Problems it can cause', 'process' => 'How it works', 'benefits' => 'Why get a professional'] as $column => $heading)
                    @if ($service->lines($column))
                        <div class="border-t-2 border-navy py-6">
                            <h2 class="!text-2xl">{{ $heading }}</h2>
                            <ul class="mt-4 space-y-3">@foreach ($service->lines($column) as $line)<li class="flex gap-3"><x-icon class="mt-0.5" style="color: var(--accent-text)" />{{ $line }}</li>@endforeach</ul>
                        </div>
                    @endif
                @endforeach
            </div>
            <a href="#quote" class="btn-accent mt-6">Get My Free Quote</a>
        </div>
    </section>
    @if ($faqs->isNotEmpty())<x-faqs :faqs="$faqs" tone="mist" />@endif
    @if ($related->isNotEmpty())
        <x-section heading="Related services">
            <ul class="flex flex-wrap gap-3">@foreach ($related as $r)<li><a class="btn-outline" href="{{ url('/services/'.$r->slug) }}">{{ $r->name }}</a></li>@endforeach</ul>
        </x-section>
    @endif
</x-layout>
