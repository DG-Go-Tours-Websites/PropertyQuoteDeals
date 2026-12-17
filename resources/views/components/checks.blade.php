{{-- Hidden until Settings lists what is really checked, one per line. --}}
@php($checks = array_filter(array_map('trim', preg_split('/\R/', (string) \App\Models\Setting::get('checks_text')))))
@if ($checks)
    <section class="section">
        <div class="wrap max-w-4xl text-center">
            <h2>How We Check Companies</h2>
            <ul class="mt-10 grid gap-4 text-left sm:grid-cols-2">
                @foreach ($checks as $check)
                    <li class="flex items-center gap-4 rounded-ui border border-line p-5 font-semibold text-navy">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-full" style="background: var(--accent); color: var(--accent-ink)"><x-icon name="shield" /></span>{{ $check }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
