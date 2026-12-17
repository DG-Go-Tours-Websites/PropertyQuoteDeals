@php($current = app(\App\Support\Site::class)->category())
<x-layout :title="($current ? $current->name.' ' : '').'FAQs | Property Quote Deals'" :description="'Answers to common questions about getting '.($current ? strtolower($current->name).' ' : '').'quotes through Property Quote Deals.'">
    <x-page-header :title="trim($current?->name.' Frequently Asked Questions')" :crumbs="['Home' => url('/'), 'FAQs' => url('/faqs')]" />
    <x-faqs :faqs="$faqs" heading="Your questions" />
</x-layout>
