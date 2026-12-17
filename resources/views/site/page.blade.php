<x-layout :title="($page->seo_title ?: $page->title).' | Property Quote Deals'" :description="$page->seo_description" :canonical="url()->current()">
    <x-page-header :title="$page->title" :crumbs="['Home' => url('/'), $page->title => url()->current()]" />
    <x-section>
        <div class="prose-page">{!! \Illuminate\Support\Str::markdown($page->body ?? '', ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
    </x-section>
</x-layout>
