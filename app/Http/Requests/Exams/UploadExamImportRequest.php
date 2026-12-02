<?php

namespace App\Http\Requests\Exams;

use App\Services\ExamImport\ExamImportService;
use Illuminate\Foundation\Http\FormRequest;

class UploadExamImportRequest extends FormRequest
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
        return ExamImportService::rules('files') + [
            'use_ai' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ExamImportService::messages('files');
    }
}
