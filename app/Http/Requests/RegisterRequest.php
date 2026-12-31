<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $method = $this->resolvedAuthMethod();

        $emailRules = $method === 'email'
            ? ['required', 'email:rfc', 'max:255', 'unique:users,email']
            : ['nullable', 'email:rfc', 'max:255', 'unique:users,email'];

        $phoneBaseRules = uz_phone_rules();
        if ($method === 'email') {
            $phoneBaseRules = array_values(array_filter(
                $phoneBaseRules,
                static fn ($rule) => $rule !== 'required'
            ));
            array_unshift($phoneBaseRules, 'nullable');
        }

        $phoneRules = array_merge($phoneBaseRules, [
            function ($attribute, $value, $fail) {
                if ($value === null || trim((string) $value) === '') {
                    return;
                }
                $normalized = uz_phone_format($value);
                if ($normalized && User::query()->where('phone', $normalized)->exists()) {
                    $fail('Bu telefon raqami allaqachon ro\'yxatdan o\'tgan.');
                }
            },
        ]);

        return [
            'contact' => ['sometimes', 'required', 'string', 'max:255'],
            'auth_method' => ['nullable', Rule::in(['phone', 'email'])],
            'first_name' => User::nameValidationRules(),
            'last_name' => User::nameValidationRules(),
            'email' => $emailRules,
            'phone' => $phoneRules,
            'is_parent' => ['nullable', 'in:1'],
            'grade' => ['nullable', 'string', Rule::in(school_student_grade_options())],
            'password' => ['required', 'string', 'min:8', 'max:32', 'confirmed'],
        ];
    }

    public function resolvedAuthMethod(): string
    {
        $contact = trim((string) $this->input('contact', ''));
        if ($contact !== '') {
            return preg_match('/[a-z@]/i', $contact) ? 'email' : 'phone';
        }

        $method = strtolower(trim((string) $this->input('auth_method', '')));
        if (in_array($method, ['phone', 'email'], true)) {
            return $method;
        }

        $hasPhone = trim((string) $this->input('phone', '')) !== '';
        $hasEmail = trim((string) $this->input('email', '')) !== '';

        if (! $hasPhone && $hasEmail) {
            return 'email';
        }

        return 'phone';
    }

    protected function prepareForValidation(): void
    {
        foreach (['contact', 'auth_method', 'phone', 'email'] as $field) {
            if (is_array($this->input($field))) {
                $this->merge([$field => null]);
            }
        }

        $contactProvided = $this->exists('contact');
        $contact = trim((string) $this->input('contact', ''));
        $method = $this->resolvedAuthMethod();
        $phoneRaw = $contactProvided ? ($method === 'phone' ? $contact : '') : trim((string) $this->input('phone', ''));
        $emailRaw = $contactProvided ? ($method === 'email' ? $contact : '') : trim((string) $this->input('email', ''));
        $normalizedPhone = $phoneRaw !== '' ? uz_phone_normalize($phoneRaw) : null;

        $this->merge([
            'auth_method' => $contactProvided && $contact !== '' ? $method : $this->input('auth_method'),
            'grade' => $this->input('is_parent') ? null : normalize_school_grade($this->input('grade')),
            'phone' => $phoneRaw === '' ? null : ($normalizedPhone ?? $phoneRaw),
            'email' => $emailRaw === '' ? null : strtolower($emailRaw),
        ]);

        if ($contactProvided) {
            $this->merge(['contact' => $contact]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            if (blank($this->input('email')) && blank($this->input('phone'))) {
                $v->errors()->add('phone', 'Kamida telefon raqami yoki email kiritilishi shart.');
            }

            $first = (string) $this->input('first_name', '');
            $last = (string) $this->input('last_name', '');
            if (User::isFullNameTaken($first, $last)) {
                $v->errors()->add(
                    'last_name',
                    'Bu ism va familiya bilan foydalanuvchi allaqachon ro‘yxatdan o‘tgan. Boshqa ism yoki familiya kiriting.'
                );
            }

            $grade = $this->input('grade');
            if ($grade && ! $this->input('is_parent')) {
                if (preg_match('/^(\d{1,2})-(.+)$/u', $grade, $m) === 1) {
                    $schoolClass = \App\Models\SchoolClass::query()
                        ->active()
                        ->where('grade_number', (int) $m[1])
                        ->where('section', \App\Models\SchoolClass::normalizeSection($m[2]))
                        ->first();

                    if ($schoolClass && $schoolClass->isFull()) {
                        $v->errors()->add(
                            'grade',
                            "{$schoolClass->display_name} sinfi to'liq ({$schoolClass->max_students} ta limit). Boshqa sinf tanlang."
                        );
                    }
                }
            }
        });
    }

    public function messages(): array
    {
        $nameMsg = User::nameValidationMessage();

        return [
            'contact.required' => 'Telefon raqam yoki email kiriting.',
            'first_name.required' => 'Ism kiritilishi shart.',
            'first_name.max' => 'Ism 120 belgidan oshmasligi kerak.',
            'first_name.regex' => $nameMsg,
            'last_name.required' => 'Familiya kiritilishi shart.',
            'last_name.max' => 'Familiya 120 belgidan oshmasligi kerak.',
            'last_name.regex' => $nameMsg,
            'email.required' => 'Email kiritilishi shart.',
            'email.email' => 'To\'g\'ri email manzil kiriting.',
            'email.unique' => 'Bu email allaqachon ro\'yxatdan o\'tgan.',
            'phone.required' => 'Telefon raqam kiritilishi shart.',
            'phone.regex' => uz_phone_validation_message(),
            'phone.unique' => 'Bu telefon raqami allaqachon ro\'yxatdan o\'tgan.',
            'grade.required' => 'Sinfni tanlash shart.',
            'grade.required_unless' => 'Sinfni tanlash shart.',
            'grade.in' => school_grade_validation_message(),
            'password.required' => 'Parol kiritilishi shart.',
            'password.min' => 'Parol kamida 8 belgidan iborat bo\'lishi kerak.',
            'password.max' => 'Parol 32 belgidan oshmasligi kerak.',
            'password.confirmed' => 'Parol tasdiqlanmadi.',
        ];
    }
}
