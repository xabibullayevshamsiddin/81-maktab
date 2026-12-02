<?php

namespace App\Http\Requests\Exams;

use App\Models\Question;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveExamImportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Preview formasi savollarni bitta JSON maydonda yuboradi: ko'p savolli importda
     * PHP max_input_vars (shared hostingda odatda 1000) chegarasiga urilmaslik uchun.
     */
    protected function prepareForValidation(): void
    {
        $json = $this->input('form_json');
        if (! is_string($json) || $json === '' || strlen($json) > 8 * 1024 * 1024) {
            return;
        }

        try {
            $data = json_decode($json, true, 16, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return;
        }

        if (is_array($data)) {
            $this->merge(array_intersect_key($data, array_flip(['questions', 'variants'])));
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'action' => ['nullable', Rule::in(['draft', 'save'])],
            'mode' => ['nullable', Rule::in(['append', 'replace'])],
            'update_plan' => ['nullable', 'boolean'],
            'passing_points' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'shuffle_questions' => ['nullable', 'boolean'],
            'shuffle_options' => ['nullable', 'boolean'],

            'variants' => ['nullable', 'array', 'max:100'],
            'variants.*.number' => ['nullable', 'integer', 'min:1', 'max:99'],

            'questions' => ['required', 'array', 'max:'.(int) config('exam_import.max_questions', 600)],
            'questions.*.include' => ['nullable', 'boolean'],
            'questions.*.type' => ['required', Rule::in([Question::TYPE_MCQ, Question::TYPE_TEXT])],
            'questions.*.body' => ['nullable', 'string', 'max:20000'],
            'questions.*.points' => ['required', 'integer', 'min:1', 'max:1000'],
            'questions.*.options' => ['nullable', 'array', 'max:6'],
            'questions.*.options.*' => ['nullable', 'string', 'max:6000'],
            'questions.*.correct' => ['nullable', Rule::in(['A', 'B', 'C', 'D', 'E', 'F'])],
            'questions.*.model_answer' => ['nullable', 'string', 'max:12000'],
            'questions.*.remove_image' => ['nullable', 'boolean'],

            'question_images' => ['nullable', 'array'],
            'question_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'questions.*.points.required' => 'Har bir savol uchun ball kiriting.',
            'questions.*.points.min' => 'Savol bali kamida 1 bo‘lishi kerak.',
            'question_images.*.image' => 'Savol rasmi JPG, PNG yoki WEBP bo‘lishi kerak.',
            'question_images.*.max' => 'Savol rasmi 5 MB dan oshmasligi kerak.',
        ];
    }
}
