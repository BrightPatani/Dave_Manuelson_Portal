<?php

namespace App\Http\Requests\Admin;

use App\Enums\TermName;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SessionTermRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $term = $this->route('session_term');

        return [
            'session' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'term' => [
                'required',
                Rule::enum(TermName::class),
                Rule::unique('session_terms', 'term')
                    ->where('session', $this->input('session'))
                    ->ignore($term?->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'session.regex' => 'Use the format 2026/2027.',
            'term.unique' => 'That term already exists for this session.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if (preg_match('/^(\d{4})\/(\d{4})$/', (string) $this->input('session'), $m) && (int) $m[2] !== (int) $m[1] + 1) {
                $validator->errors()->add('session', 'The second year must follow the first, for example 2026/2027.');
            }
        }); // Add a custom validation rule to ensure that the second year in the session follows the first year
    }
}