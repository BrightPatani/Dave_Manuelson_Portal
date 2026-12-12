<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BulkAssignmentRequest extends FormRequest
{
   public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'teacher_id' => ['required', 'integer'],
            'subject_id' => ['required', 'integer'],
            'class_ids' => ['required', 'array', 'min:1'],
            'class_ids.*' => ['integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'class_ids.required' => 'Tick at least one class.',
            'class_ids.min' => 'Tick at least one class.',
        ];
    }
}
