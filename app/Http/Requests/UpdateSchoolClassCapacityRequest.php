<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolClassCapacityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->canManageSystem();
    }

    public function rules(): array
    {
        return [
            'max_students' => ['nullable', 'integer', 'min:1', 'max:9999'],
        ];
    }

    public function messages(): array
    {
        return [
            'max_students.integer' => 'Limit butun son bo\'lishi kerak.',
            'max_students.min' => 'Limit kamida 1 ta bo\'lishi kerak.',
            'max_students.max' => 'Limit 9999 tadan oshmasligi kerak.',
        ];
    }

    public function limit(): ?int
    {
        $value = $this->validated('max_students');

        return $value === null || $value === '' ? null : (int) $value;
    }
}
