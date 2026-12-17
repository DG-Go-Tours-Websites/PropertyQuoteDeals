<?php

namespace App\Http\Requests;

use App\Models\Category;
use App\Services\Recaptcha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** One request class for every service: the category's form definition drives the rules. */
class EnquiryRequest extends FormRequest
{
    public const COUNTIES = ['Carlow', 'Cavan', 'Clare', 'Cork', 'Donegal', 'Dublin', 'Galway', 'Kerry', 'Kildare', 'Kilkenny', 'Laois', 'Leitrim', 'Limerick', 'Longford', 'Louth', 'Mayo', 'Meath', 'Monaghan', 'Offaly', 'Roscommon', 'Sligo', 'Tipperary', 'Waterford', 'Westmeath', 'Wexford', 'Wicklow'];

    public const BEST_TIMES = ['Morning', 'Afternoon', 'Evening', 'Any time'];

    private ?Category $category = null;

    public function category(): Category
    {
        return $this->category ??= Category::where('slug', $this->route('category'))->where('is_published', true)->firstOrFail();
    }

    protected function prepareForValidation(): void
    {
        $clean = fn ($v) => is_string($v) ? trim(strip_tags($v)) : $v;
        $input = [];
        foreach (['first_name', 'last_name', 'phone', 'email', 'eircode', 'town', 'details'] as $key) {
            $input[$key] = $clean($this->input($key));
        }
        $input['answers'] = array_map($clean, (array) $this->input('answers', []));
        // A string, so a tampered array value is treated as missing.
        $input['g-recaptcha-response'] = (string) $this->input('g-recaptcha-response');
        $this->merge($input);
    }

    public function rules(): array
    {
        $form = $this->category()->form;

        $rules = [
            'problem' => ['required', Rule::in($form['problems'])],
            'property_type' => ['required', Rule::in($form['property_types'])],
            'urgency' => ['required', Rule::in($form['urgencies'])],
            'county' => ['required', Rule::in(self::COUNTIES)],
            'town' => ['required', 'string', 'max:100'],
            'eircode' => ['nullable', 'regex:/^[A-Za-z]\d[\dWw]\s?[0-9A-Za-z]{4}$/'],
            'answers' => ['array'],
            'details' => ['nullable', 'string', 'max:2000'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?(?=(?:\D*\d){7,15}\D*$)[\d\s().-]+$/'],
            'email' => ['nullable', 'email:rfc', 'max:150'],
            'best_time' => ['nullable', Rule::in(self::BEST_TIMES)],
            'consent' => ['accepted'],
            'marketing_consent' => ['nullable', 'boolean'],
            'service_id' => ['nullable', Rule::exists('services', 'id')->where('category_id', $this->category()->id)],
            'page_url' => ['nullable', 'string', 'max:2000'],
            'attr_first' => ['nullable', 'string', 'max:4000'],
            'attr_last' => ['nullable', 'string', 'max:4000'],
            // "required" matters: Laravel skips closure rules when a value is empty.
            'g-recaptcha-response' => ['bail', 'required', function ($attribute, $value, $fail) {
                if (! app(Recaptcha::class)->passes($value, $this->ip())) {
                    $fail('Please tick the "I\'m not a robot" box.');
                }
            }],
        ];

        foreach ($form['questions'] ?? [] as $q) {
            $rules['answers.'.$q['key']] = [
                $q['required'] ? 'required' : 'nullable',
                $q['type'] === 'text' ? 'max:200' : Rule::in($q['options']),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Please tick the box so we can send your details to local companies.',
            'eircode.regex' => 'That does not look like an Eircode. You can also leave it blank.',
            'phone.regex' => 'Please enter a valid phone number.',
            'g-recaptcha-response.required' => 'Please tick the "I\'m not a robot" box.',
            'problem.required' => 'Please choose what you need help with.',
        ];
    }

    public function attributes(): array
    {
        $names = ['property_type' => 'property type', 'first_name' => 'first name', 'last_name' => 'last name', 'town' => 'town or area'];
        foreach ($this->category()->form['questions'] ?? [] as $q) {
            $names['answers.'.$q['key']] = '"'.$q['label'].'"';
        }

        return $names;
    }

    protected function getRedirectUrl(): string
    {
        return strtok(url()->previous(), '#').'#quote';
    }
}
