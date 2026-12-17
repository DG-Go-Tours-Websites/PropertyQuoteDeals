{{-- Hidden until Settings lists the places partner companies cover, one per line. --}}
@php($areas = array_filter(array_map('trim', preg_split('/\R/', (string) \App\Models\Setting::get('coverage_areas')))))
@if ($areas)
    <section class="section" style="background: var(--cream)">
        <div class="wrap max-w-4xl text-center">
            <h2>Areas We Cover</h2>
            <ul class="mt-10 flex flex-wrap justify-center gap-3">
                @foreach ($areas as $area)
                    <li class="flex items-center gap-2 rounded-full bg-white px-5 py-3 font-semibold text-navy shadow-sm"><x-icon name="pin" />{{ $area }}</li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
