<x-mail::message>
# New quote request

@include('mail._details')

<x-mail::button :url="\App\Support\Site::main('admin/enquiries/'.$enquiry->id)">
Open in admin
</x-mail::button>
</x-mail::message>
