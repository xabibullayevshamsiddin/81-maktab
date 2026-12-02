<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->has('login')) {
            return [
                'login' => ['required', 'string', 'min:3', 'max:255'],
                'password' => ['required', 'string'],
                'remember' => ['nullable', 'boolean'],
            ];
        }

        return [
            'phone' => ['required', 'string', 'min:9'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'Telefon raqami yoki email kiritilishi shart.',
            'login.min' => "Telefon raqami yoki emailni to'g'ri formatda kiriting.",
            'phone.required' => 'Telefon raqami kiritilishi shart.',
            'phone.min' => "Telefon raqami to'g'ri formatda kiriting.",
            'password.required' => 'Parol kiritilishi shart.',
        ];
    }
}
