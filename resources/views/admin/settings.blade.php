@php($sections = \App\Http\Controllers\Admin\SettingsController::SECTIONS)
<x-admin :title="$sections[$section][0]">
    <div class="mb-5 flex gap-1.5 overflow-x-auto border-b border-line pb-3" role="tablist" aria-label="Settings sections">
        @foreach ($sections as $slug => [$label, $icon])
            <a href="{{ route('admin.settings', $slug) }}" @class(['adm-tab', 'is-active' => $slug === $section])><x-admin-icon :name="$icon"/>{{ $label }}</a>
        @endforeach
    </div>

    @if ($groups)
        <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-4">
            @csrf @method('PUT')
            <input type="hidden" name="section" value="{{ $section }}">
            @foreach ($groups as $group => $fields)
                <fieldset class="card space-y-4"><legend class="sr-only">{{ $group }}</legend>
                    @foreach ($fields as $key => $field)
                        <div>
                            <label class="label" for="{{ $key }}">{{ $field[0] }}</label>
                            @if ($field[1] === 'image')
                                <input class="input" type="file" id="{{ $key }}" name="{{ $key }}" accept="image/jpeg,image/png,image/webp">
                                @if (\App\Models\Setting::get($key))<label class="mt-2 flex gap-2 text-sm"><input type="checkbox" name="{{ $key }}_remove" value="1"> Remove the current photo</label>@endif
                            @elseif ($field[1] === 'textarea')<textarea class="input" id="{{ $key }}" name="{{ $key }}" rows="3">{{ old($key, \App\Models\Setting::get($key)) }}</textarea>
                            @else<input class="input" id="{{ $key }}" name="{{ $key }}" value="{{ old($key, \App\Models\Setting::get($key)) }}">@endif
                            @if ($field[3] ?? null)<p class="mt-1 text-sm text-muted">{{ $field[3] }}</p>@endif
                        </div>
                    @endforeach
                </fieldset>
            @endforeach
            <button class="btn-navy">Save {{ strtolower($sections[$section][0]) }}</button>
        </form>
    @else
        <div class="grid max-w-3xl gap-4">
            <div class="card flex items-start gap-4"><span class="adm-badge-icon"><x-admin-icon name="users"/></span>
                <div class="flex-1"><h2>CRM: GoHighLevel</h2>
                    <p class="mt-1 text-sm text-muted">Every enquiry is sent to GoHighLevel as a contact. The token and location ID are set in the server's .env file, never here.</p></div>
                <span class="badge {{ $crmEnabled ? 'badge-completed' : 'badge-lost' }}">{{ $crmEnabled ? 'Connected' : 'Off' }}</span>
            </div>
            <div class="card flex items-start gap-4"><span class="adm-badge-icon"><x-admin-icon name="sheet"/></span>
                <div class="flex-1"><h2>Backup log: Google Sheet</h2>
                    <p class="mt-1 text-sm text-muted">Every enquiry is also added to a sheet, one tab per service, in case the CRM misses it.</p>
                    <a class="btn-outline mt-3" href="{{ route('admin.lead-sheet.edit') }}">Open Google Sheet log</a></div>
                <span class="badge {{ $sheetOn ? 'badge-completed' : 'badge-lost' }}">{{ $sheetOn ? 'On' : 'Off' }}</span>
            </div>
            <div class="card flex items-start gap-4"><span class="adm-badge-icon"><x-admin-icon name="chart"/></span>
                <div class="flex-1"><h2>Tracking</h2>
                    <p class="mt-1 text-sm text-muted">Google Tag Manager and Meta Pixel IDs.</p>
                    <a class="btn-outline mt-3" href="{{ route('admin.settings', 'tracking') }}">Open tracking settings</a></div>
            </div>
        </div>
    @endif
</x-admin>
