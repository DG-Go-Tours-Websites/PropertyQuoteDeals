{{-- Shows only reviews that have been published in the admin. --}}
@props(['testimonials'])
@if ($testimonials->isNotEmpty())
    <section class="lg:grid lg:grid-cols-2" style="background: var(--cream)">
        <div class="flex flex-col justify-center px-5 py-20 sm:px-8 sm:py-28 lg:py-32 lg:pl-[max(2rem,calc((100vw-72rem)/2+2rem))]">
            <h2 class="!text-2xl sm:!text-3xl mb-6">What Our Customers Say</h2>
            <x-testimonials :testimonials="$testimonials" />
        </div>
        <div class="h-64 lg:h-full"><x-picture base="images/couple" alt="A couple relaxing on their sofa at home" sizes="(min-width: 1024px) 50vw, 100vw" class="size-full object-cover" /></div>
    </section>
@endif
