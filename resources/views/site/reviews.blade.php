<x-layout title="Reviews | Property Quote Deals" description="Reviews from people who used our free quote-matching service." :noindex="$testimonials->isEmpty()">
    <x-page-header title="Reviews" />
    <x-section>
        @if ($testimonials->isEmpty())
            <p>There are no reviews to show yet.</p>
        @else
            <x-testimonials :testimonials="$testimonials" />
        @endif
    </x-section>
</x-layout>
