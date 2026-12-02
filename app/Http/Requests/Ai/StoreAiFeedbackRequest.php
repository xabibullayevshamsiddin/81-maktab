<?php

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class StoreAiFeedbackRequest extends FormRequest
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
            'interaction_id' => ['required', 'integer', 'exists:ai_interactions,id'],
            'helpful' => ['required', 'boolean'],
            'reason' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'interaction_id.required' => 'Fikrni saqlab bo‘lmadi. Sahifani yangilab, qayta urinib ko‘ring.',
            'interaction_id.exists' => 'Fikrni saqlab bo‘lmadi. Sahifani yangilab, qayta urinib ko‘ring.',
            'helpful.required' => 'Fikringizni tanlang.',
            'helpful.boolean' => 'Fikringizni tanlang.',
            'reason.max' => 'Izoh juda uzun — iltimos, qisqaroq yozing.',
        ];
    }
}
