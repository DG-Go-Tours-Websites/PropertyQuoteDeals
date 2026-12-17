<x-admin title="Settings">
    <form method="post" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-4">
        @csrf @method('PUT')
        @foreach ($groups as $group => $fields)
            <fieldset class="card space-y-4"><legend class="font-semibold text-navy">{{ $group }}</legend>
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
        <button class="btn-navy">Save settings</button>
    </form>
    <div class="card mt-4 max-w-3xl text-sm"><h2 class="!text-lg mb-2">CRM integration</h2>
        <p>GoHighLevel is <strong>{{ $crmEnabled ? 'enabled' : 'disabled' }}</strong>. Credentials are set in the server's .env file, never here.</p>
    </div>
</x-admin>
