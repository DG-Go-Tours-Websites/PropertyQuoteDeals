<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Enquiry;
use App\Services\Images;
use App\Support\AdminResources;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    /** Keys every category needs, so a new one renders before all its copy is written. */
    private const CATEGORY_DEFAULTS = [
        'content' => ['card_text' => '', 'card_list' => '', 'quote_label' => '', 'h1' => '', 'headline' => '', 'why' => [], 'subheading' => '', 'intro' => '', 'points' => [], 'form_heading' => '', 'services_heading' => '', 'cards' => [], 'also' => '', 'steps' => [], 'price_heading' => '', 'price_text' => '', 'final_heading' => '', 'final_text' => '', 'cross_text' => ''],
        'form' => ['intro' => '', 'problem_label' => '', 'problems' => [], 'property_types' => [], 'urgencies' => [], 'safety_note' => '', 'questions' => [], 'consent' => ''],
    ];

    public function index(Request $request, string $resource)
    {
        $def = $this->definition($request, $resource);
        $query = $def['model']::query();
        if ($def['sortable'] ?? false) {
            $query->orderBy('sort');
        }
        $records = $query->orderBy('id')->paginate(50);

        return view('admin.resource.index', compact('resource', 'def', 'records'));
    }

    public function create(Request $request, string $resource)
    {
        $def = $this->definition($request, $resource);
        abort_if($def['locked'] ?? false, 404);

        return view('admin.resource.form', ['resource' => $resource, 'def' => $def, 'record' => new $def['model']]);
    }

    public function store(Request $request, string $resource)
    {
        $def = $this->definition($request, $resource);
        abort_if($def['locked'] ?? false, 404);
        $this->save($request, $resource, new $def['model']);

        return redirect()->route('admin.resource.index', $resource)->with('status', 'Saved.');
    }

    public function edit(Request $request, string $resource, int $id)
    {
        $record = $this->find($request, $resource, $id);

        return view('admin.resource.form', ['resource' => $resource, 'def' => AdminResources::get($resource, $record), 'record' => $record]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $this->save($request, $resource, $this->find($request, $resource, $id));

        return back()->with('status', 'Saved.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $def = $this->definition($request, $resource);
        abort_if($def['locked'] ?? false, 404);
        $record = $this->find($request, $resource, $id);

        if ($record instanceof Category && Enquiry::where('category_id', $id)->exists()) {
            return back()->withErrors('This category has enquiries, so it cannot be deleted. Unpublish it instead.');
        }
        if ($resource === 'users' && $record->is($request->user())) {
            return back()->withErrors('You cannot delete your own account.');
        }
        $record->delete();

        return redirect()->route('admin.resource.index', $resource)->with('status', 'Deleted.');
    }

    public function toggle(Request $request, string $resource, int $id, string $field)
    {
        $def = $this->definition($request, $resource);
        abort_unless(isset($def['toggles'][$field]), 404);
        $record = $this->find($request, $resource, $id);
        $record->update([$field => ! $record->{$field}]);

        return back()->with('status', 'Updated.');
    }

    public function move(Request $request, string $resource, int $id, string $direction)
    {
        $def = $this->definition($request, $resource);
        abort_unless(($def['sortable'] ?? false) && in_array($direction, ['up', 'down']), 404);
        $record = $this->find($request, $resource, $id);

        $query = $def['model']::query()->orderBy('sort')->orderBy('id');
        if (is_string($def['sortable'])) {
            $query->where($def['sortable'], $record->{$def['sortable']});
        }
        $ids = $query->pluck('id')->all();
        $i = array_search($record->id, $ids);
        $j = $direction === 'up' ? $i - 1 : $i + 1;
        if (isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
            foreach ($ids as $position => $recordId) {
                $def['model']::whereKey($recordId)->update(['sort' => $position]);
            }
        }

        return back();
    }

    private function definition(Request $request, string $resource): array
    {
        $def = AdminResources::get($resource);
        abort_if(($def['admin'] ?? false) ? ! $request->user()->hasRole('admin') : ! $request->user()->canEditContent(), 403);

        return $def;
    }

    private function find(Request $request, string $resource, int $id)
    {
        return $this->definition($request, $resource)['model']::findOrFail($id);
    }

    private function save(Request $request, string $resource, $record): void
    {
        $def = AdminResources::get($resource, $record->exists ? $record : null);
        if (collect($def['fields'])->contains('name', 'slug') && blank($request->input('slug'))) {
            $request->merge(['slug' => Str::slug((string) $request->input('name'))]);
        }
        $rules = $names = [];
        foreach ($def['fields'] as $field) {
            $rules[$field['name']] = $field['rules'];
            $names[$field['name']] = strtolower($field['label']);
        }
        $request->validate($rules, [], $names);

        $data = $relations = $json = [];
        foreach ($def['fields'] as $field) {
            ['name' => $name, 'type' => $type] = $field;
            $value = $request->input($name);

            if (str_contains($name, '.')) {
                [$column, $key] = explode('.', $name, 2);
                $json[$column][$key] = match ($type) {
                    'lines' => $this->lines($value),
                    'pairs' => array_map(fn ($l) => array_combine(['title', 'text'], array_map('trim', array_pad(explode('|', $l, 2), 2, ''))), $this->lines($value)),
                    'questions' => $this->questions($value),
                    default => (string) $value,
                };
            } elseif ($type === 'multi') {
                $relations[$name] = (array) $value;
            } elseif ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($type === 'image') {
                if ($request->hasFile($name)) {
                    $data[$name] = app(Images::class)->store($request->file($name));
                }
            } elseif ($type === 'password') {
                if (filled($value)) {
                    $data[$name] = $value;
                }
            } elseif ($type === 'number') {
                $data[$name] = (int) $value;
            } else {
                $data[$name] = $value;
            }
        }
        foreach ($json as $column => $values) {
            $data[$column] = array_merge(self::CATEGORY_DEFAULTS[$column], $record->{$column} ?? [], $values);
        }
        // You cannot lock yourself out.
        if ($resource === 'users' && $record->exists && $record->is($request->user())) {
            $data['role'] = $record->role;
            $data['is_active'] = true;
        }

        $record->fill($data)->save();
        foreach ($relations as $name => $ids) {
            $record->{$name}()->sync($ids);
        }
    }

    private function lines(?string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $value))));
    }

    private function questions(?string $value): array
    {
        $questions = [];
        foreach ($this->lines($value) as $line) {
            [$key, $label, $type, $required, $options] = array_map('trim', array_pad(explode('|', $line, 5), 5, ''));
            $options = array_values(array_filter(array_map('trim', explode(';', $options))));
            $key = Str::slug($key, '_');
            if ($key === '' || $label === '') {
                continue;
            }
            $questions[] = [
                'key' => $key, 'label' => $label,
                'type' => in_array($type, ['chips', 'select']) && $options ? $type : 'text',
                'required' => $required === 'required', 'options' => $options,
            ];
        }

        return $questions;
    }
}
