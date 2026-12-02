<?php

namespace App\Http\Requests\Ai;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class GenerateAiMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * Foydalanuvchiga texnik/inglizcha xabar ko'rinmasligi uchun iliq matnlar.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'message.required' => 'Iltimos, savolingizni yozing.',
            'message.string' => 'Iltimos, savolingizni matn ko‘rinishida yozing.',
            'message.max' => 'Savolingiz juda uzun — iltimos, qisqaroq yozib ko‘ring.',
        ];
    }

    public function message(): string
    {
        return trim((string) $this->validated('message'));
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'error' => (string) $validator->errors()->first(),
            'errors' => $validator->errors(),
        ], 422));
    }
}
