<?php

namespace App\Http\Requests\Admin;

use App\Enums\Section;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SectionSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [];
        foreach (Section::cases() as $section) {
            $rules["{$section->value}.ca_max"] = ['required', 'integer', 'min:0', 'max:100'];
            $rules["{$section->value}.exam_max"] = ['required', 'integer', 'min:0', 'max:100'];
        } // Define validation rules for each section's CA and exam maximums
        return $rules;
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            foreach (Section::cases() as $section) {
                $ca = (int) $this->input("{$section->value}.ca_max");
                $exam = (int) $this->input("{$section->value}.exam_max");
                if ($ca + $exam !== 100) {
                    $validator->errors()->add($section->value . '.ca_max', $section->label() . ': CA and exam maximums must add up to 100.');
                }
            }
        }); // Add a custom validation rule to ensure that the sum of CA and exam maximums equals 100 for each section
    }
}