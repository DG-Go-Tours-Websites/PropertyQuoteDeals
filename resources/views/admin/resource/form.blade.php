<x-admin :title="($record->exists ? 'Edit: '.$record->{$def['title']} : 'Add new').' · '.\App\Support\AdminResources::all()[$resource]">
    <form method="post" enctype="multipart/form-data" class="card max-w-3xl space-y-4"
          action="{{ $record->exists ? route('admin.resource.update', [$resource, $record->id]) : route('admin.resource.store', $resource) }}">
        @csrf @if ($record->exists) @method('PUT') @endif
        @foreach ($def['fields'] as $field)
            @php
                ['name' => $name, 'type' => $type, 'label' => $label] = $field;
                $input = str_contains($name, '.') ? preg_replace('/\.(.+)$/', '[$1]', $name) : $name;
                $id = 'f-'.str_replace('.', '-', $name);
                if ($type === 'multi') { $current = $record->exists ? $record->{$name}->pluck('id')->all() : []; }
                else { $current = data_get($record, $name); }
                if (! $record->exists && in_array($name, ['is_active'])) { $current = true; }
                if ($type === 'pairs') { $current = collect($current)->map(fn ($p) => $p['title'].' | '.$p['text'])->implode("\n"); }
                if ($type === 'lines') { $current = implode("\n", (array) $current); }
                if ($type === 'questions') { $current = collect($current)->map(fn ($q) => implode(' | ', [$q['key'], $q['label'], $q['type'], $q['required'] ? 'required' : 'optional', implode('; ', $q['options'])]))->implode("\n"); }
                if ($type === 'date' && $current) { $current = \Illuminate\Support\Carbon::parse($current)->format('Y-m-d'); }
                $value = old($name, $current);
                $options = $field['options'] instanceof \Closure ? $field['options']() : $field['options'];
            @endphp
            <div>
                @if ($type === 'checkbox')
                    <input type="hidden" name="{{ $input }}" value="0">
                    <label class="flex gap-2 text-sm font-semibold"><input type="checkbox" name="{{ $input }}" value="1" @checked($value)> {{ $label }}</label>
                @else
                    <label class="label" for="{{ $id }}">{{ $label }}</label>
                    @if ($type === 'select')
                        <select class="input" id="{{ $id }}" name="{{ $input }}"><option value="">None</option>@foreach ($options as $k => $v)<option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $v }}</option>@endforeach</select>
                    @elseif ($type === 'multi')
                        <select class="input" id="{{ $id }}" name="{{ $input }}[]" multiple size="{{ min(8, max(3, count($options))) }}">@foreach ($options as $k => $v)<option value="{{ $k }}" @selected(in_array($k, (array) $value))>{{ $v }}</option>@endforeach</select>
                    @elseif (in_array($type, ['textarea', 'lines', 'pairs', 'questions']))
                        <textarea class="input" id="{{ $id }}" name="{{ $input }}" rows="{{ $name === 'body' ? 14 : 5 }}">{{ $value }}</textarea>
                    @elseif ($type === 'image')
                        @if ($current)<img src="{{ asset($current.'-480.webp') }}" alt="Current image" class="mb-2 w-48 rounded-ui">@endif
                        <input class="input" id="{{ $id }}" type="file" name="{{ $input }}" accept="image/jpeg,image/png,image/webp">
                    @else
                        <input class="input" id="{{ $id }}" type="{{ $type }}" name="{{ $input }}" value="{{ $type === 'password' ? '' : $value }}" @if ($type === 'password') autocomplete="new-password" @endif>
                    @endif
                @endif
                @if ($field['help'])<p class="mt-1 text-sm text-muted">{{ $field['help'] }}</p>@endif
                @error($name)<p class="error">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <button class="btn-navy">Save</button>
        <a class="btn-outline" href="{{ route('admin.resource.index', $resource) }}">Back</a>
    </form>
    @if ($record->exists && ! ($def['locked'] ?? false))
        <form method="post" action="{{ route('admin.resource.destroy', [$resource, $record->id]) }}" class="mt-4" onsubmit="return confirm('Delete this permanently?')">@csrf @method('DELETE')<button class="btn-outline !text-danger">Delete</button></form>
    @endif
</x-admin>
