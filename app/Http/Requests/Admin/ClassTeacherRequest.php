<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ClassTeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Validation rules for assigning primary class teachers to classes. The 'teachers' array maps class IDs to teacher IDs.
    public function rules(): array
    {
        $teacherIds = User::role(RoleName::PrimaryClassTeacher->value)->pluck('id')->all();

        return [
            'teachers' => ['required', 'array'],
            'teachers.*' => ['nullable', Rule::in($teacherIds)],
        ];
    }

    public function messages(): array
    {
        return ['teachers.*.in' => 'Choose a primary class teacher from the list.'];
    }

    // Custom validation to ensure that no teacher is assigned to more than one class.
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $chosen = array_filter((array) $this->input('teachers', []));
            $counts = array_count_values($chosen);
            $duplicates = array_keys(array_filter($counts, fn ($n) => $n > 1));

            if ($duplicates) {
                $names = User::whereIn('id', $duplicates)->pluck('name')->join(', ');
                $validator->errors()->add('teachers', "A teacher can take charge of only one class. Check: {$names}.");
            }
        });
    }
}