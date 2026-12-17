<x-layout title="Thank You | Property Quote Deals" :noindex="true">
    @if ($lead)
        <x-slot:head>
            <script>
                window.dataLayer = window.dataLayer || [];
                (function () {
                    var key = 'pqd_lead_' + @js($lead['reference']);
                    if (sessionStorage.getItem(key)) return;
                    sessionStorage.setItem(key, '1');
                    dataLayer.push({ event: 'generate_lead', lead_service: @js($lead['service']), lead_id: @js($lead['reference']) });
                    // Meta Lead: the reference is the event ID, so a later server-side (Conversions API) send can be de-duplicated against it.
                    if (window.fbq) fbq('track', 'Lead', { content_name: @js($lead['service']) }, { eventID: @js($lead['reference']) });
                })();
            </script>
        </x-slot:head>
    @endif
    <x-page-header title="Thank You">
        <p class="font-display text-2xl font-bold text-white">Your Request Has Been Sent</p>
        <p class="mt-2">We've sent your request to local companies that cover your area. You'll get up to 3 quotes.</p>
        @if ($lead)<p class="mt-2 text-base">Your reference: <strong>{{ $lead['reference'] }}</strong></p>@endif
    </x-page-header>
    <x-steps heading="What Happens Next" :items="[
        ['title' => 'Check Your Email', 'text' => 'We\'ve sent you a confirmation. If you don\'t see it, check your spam folder.'],
        ['title' => 'Companies Get in Touch', 'text' => 'They\'ll ring or email you to confirm the details and give a quote. Please keep your phone nearby.'],
        ['title' => 'Compare and Choose', 'text' => 'Take your time. Pick the company you like, or none at all.'],
    ]" />
    <x-section>
        <p class="max-w-2xl text-lg leading-8">Before you say yes, ask what's included, whether the price is fixed or an estimate, and whether the company is insured.</p>
        <a class="btn-navy mt-6" href="{{ url('/') }}">Back to home</a>
    </x-section>
</x-layout>
