<x-mail::message>
# Thank you, {{ \App\Models\Enquiry::plain($enquiry->first_name) }}

We've received your {{ strtolower($enquiry->category->name) }} request. We'll send it to up to 3 local companies that cover your area, and they will contact you with their quotes.

**Your reference:** {{ $enquiry->reference }}

Before you say yes to a quote, ask what's included, whether the price is fixed or an estimate, and whether the company is insured.

Property Quote Deals is a quote-matching service. We don't carry out the work ourselves. Any agreement is between you and the company you choose.
</x-mail::message>
