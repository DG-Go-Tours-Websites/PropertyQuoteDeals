<x-layout :title="$category->name.' Services | Free Quotes'" :description="'Browse '.strtolower($category->name).' jobs and get up to 3 free quotes from local companies.'" :canonical="$category->url('/services')">
    <x-page-header :title="$category->name.' Services'" :crumbs="['Home' => $category->url(), 'Services' => $category->url('/services')]" />
    <x-section>
        @if ($services->isEmpty())
            <p>Tell us what you need on our <a class="underline" href="{{ url('/#quote') }}">quote form</a>.</p>
        @else
            <ul class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($services as $s)
                    <li>
                        <a class="lift flex h-full flex-col overflow-hidden rounded-panel border border-line" href="{{ url('/services/'.$s->slug) }}">
                            <span class="photo aspect-[4/3] !rounded-none"><x-picture :base="$s->image ?: $category->image" alt="" sizes="(min-width: 1024px) 33vw, 100vw" /></span>
                            <span class="block p-5"><h2 class="!text-xl">{{ $s->name }}</h2><span class="mt-2 block text-muted">{{ $s->summary }}</span></span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-section>
</x-layout>
