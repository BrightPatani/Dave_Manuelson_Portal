<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ClassAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'teachers' => ['nullable', 'array'],
            'teachers.*' => ['nullable', 'integer'],
        ];
    }
}