<?php

namespace App\Http\Requests;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class SelectStudentGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user instanceof User
            && ! $user->isParent()
            && $user->hasRole(User::ROLE_USER);
    }

    public function prepareForValidation(): void
    {
        if ($this->routeIs('onboarding.store') && $this->boolean('is_parent')) {
            $this->merge(['grade' => null]);
            return;
        }

        if ($this->exists('grade')) {
            $this->merge([
                'grade' => normalize_school_grade($this->input('grade')),
            ]);
        }
    }

    public function rules(): array
    {
        if ($this->routeIs('onboarding.store')) {
            return [
                'is_parent' => ['nullable', 'in:1'],
                'grade' => ['required_unless:is_parent,1', 'nullable', 'string', Rule::in(school_student_grade_options())],
            ];
        }

        return [
            'grade' => ['required', 'string', Rule::in(school_student_grade_options())],
        ];
    }

    public function messages(): array
    {
        return [
            'grade.required' => 'Sinfni tanlang.',
            'grade.required_unless' => 'Sinfni tanlang yoki "Men ota-onaman" tugmasini belgilang.',
            'grade.in' => school_grade_validation_message(),
        ];
    }

    /**
     * After basic validation passes, verify the selected class is not over capacity.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->any()) {
                return;
            }

            if ($this->routeIs('onboarding.store') && $this->boolean('is_parent')) {
                return;
            }

            $grade = $this->input('grade');
            if (! $grade) {
                return;
            }

            // Parse grade string like "3-A" or "5-V UT/ДО" into grade_number and section
            if (preg_match('/^(\d{1,2})-(.+)$/u', $grade, $m) !== 1) {
                return;
            }

            $schoolClass = SchoolClass::query()
                ->active()
                ->where('grade_number', (int) $m[1])
                ->where('section', SchoolClass::normalizeSection($m[2]))
                ->first();

            if (! $schoolClass) {
                return;
            }

            // Skip capacity check if the user is just keeping their current grade
            $currentUser = $this->user();
            if ($currentUser && normalize_school_grade((string) ($currentUser->grade ?? '')) === $grade) {
                return;
            }

            if ($schoolClass->isFull()) {
                $validator->errors()->add(
                    'grade',
                    "{$schoolClass->display_name} sinfi to'liq ({$schoolClass->max_students} ta limit). Boshqa sinf tanlang."
                );
            }
        });
    }
}
