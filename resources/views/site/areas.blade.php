<x-layout title="Areas We Cover" description="Areas where we match homeowners with local companies.">
    <x-page-header title="Areas We Cover" />
    <x-section>
        <ul class="flex flex-wrap gap-3">@foreach ($areas as $a)<li><a class="btn-outline" href="{{ url('/areas/'.$a->slug) }}">{{ $a->name }}</a></li>@endforeach</ul>
    </x-section>
</x-layout>
