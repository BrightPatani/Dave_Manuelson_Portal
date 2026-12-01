<?php

namespace App\Http\Requests\Admin;

use App\Enums\Section;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SchoolClassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $class = $this->route('school_class');

        $rules = [
            'name' => ['required', 'string', 'max:100', Rule::unique('school_classes', 'name')->ignore($class?->id)],
        ];

        // The section is chosen once, when the class is created.
        if (! $class) {
            $rules['section'] = ['required', Rule::enum(Section::class)];
        } 

        return $rules;
    }
}