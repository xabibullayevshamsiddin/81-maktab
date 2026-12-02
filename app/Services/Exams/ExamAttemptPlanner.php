<?php

namespace App\Services\Exams;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Result;
use Illuminate\Support\Collection;

/**
 * O'quvchi imtihonni boshlaganda unga tushadigan variant, savollar tartibi va
 * har bir savoldagi javoblar tartibini belgilaydi.
 *
 * Baholash option_id bo'yicha ishlaydi (Answer -> Option.is_correct), shuning uchun
 * javoblarni aralashtirish natijaga ta'sir qilmaydi: bu yerda faqat ko'rsatish tartibi saqlanadi.
 */
class ExamAttemptPlanner
{
    /**
     * @return array{variant: int|null, question_ids: list<int>, option_order: array<string, list<int>>}
     */
    public function plan(Exam $exam): array
    {
        $variant = $this->pickVariant($exam);

        /** @var Collection<int, Question> $questions */
        $questions = $exam->questionsForVariant($variant)
            ->with(['options' => fn ($query) => $query->select(['id', 'question_id', 'label'])->orderBy('label')->orderBy('id')])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'exam_id', 'variant', 'question_type', 'sort_order']);

        $questionIds = $questions->pluck('id')->map(static fn ($id): int => (int) $id);
        if ($exam->shuffle_questions ?? true) {
            $questionIds = $questionIds->shuffle();
        }

        $optionOrder = [];
        foreach ($questions as $question) {
            if ($question->isTextType() || $question->options->isEmpty()) {
                continue;
            }

            $optionIds = $question->options->pluck('id')->map(static fn ($id): int => (int) $id);
            if ($exam->shuffle_options ?? true) {
                $optionIds = $optionIds->shuffle();
            }

            $optionOrder[(string) $question->id] = $optionIds->values()->all();
        }

        return [
            'variant' => $variant,
            'question_ids' => $questionIds->values()->all(),
            'option_order' => $optionOrder,
        ];
    }

    /**
     * Variantlarni teng taqsimlash: shu imtihonda eng kam tushgan variantlardan biri tasodifiy tanlanadi.
     * Natijada ketma-ket kirgan o'quvchilarga turli variantlar tushadi (1-variant, 7-variant, ...).
     */
    public function pickVariant(Exam $exam): ?int
    {
        $variants = $exam->variantNumbers();
        if ($variants === []) {
            return null;
        }

        $usage = Result::query()
            ->where('exam_id', $exam->id)
            ->whereNotNull('variant')
            ->selectRaw('variant, COUNT(*) as aggregate')
            ->groupBy('variant')
            ->pluck('aggregate', 'variant')
            ->mapWithKeys(static fn ($count, $variant): array => [(int) $variant => (int) $count]);

        $min = min(array_map(static fn (int $variant): int => (int) ($usage[$variant] ?? 0), $variants));
        $candidates = array_values(array_filter(
            $variants,
            static fn (int $variant): bool => (int) ($usage[$variant] ?? 0) === $min
        ));

        return $candidates[random_int(0, count($candidates) - 1)];
    }

    /**
     * Sessiya uchun: savol javoblarini saqlangan tartibda qaytaradi.
     * Tartib saqlanmagan (eski natijalar) yoki yangi javob qo'shilgan bo'lsa, label bo'yicha tartib saqlanadi.
     *
     * @param  Collection<int, \App\Models\Option>  $options
     * @return Collection<int, \App\Models\Option>
     */
    public static function orderOptions(Collection $options, ?array $savedOrder): Collection
    {
        $sorted = $options->sortBy([['label', 'asc'], ['id', 'asc']])->values();
        if (! is_array($savedOrder) || $savedOrder === []) {
            return $sorted;
        }

        $position = array_flip(array_map('intval', $savedOrder));

        return $sorted
            ->sortBy(static fn ($option): int => $position[(int) $option->id] ?? (1000 + (int) $option->id))
            ->values();
    }

    /**
     * Ko'rsatish uchun pozitsion harf: 0 -> A, 1 -> B, ...
     */
    public static function displayLabel(int $index): string
    {
        return chr(ord('A') + max(0, min(25, $index)));
    }

    /**
     * O'quvchi ko'rgan tartib bo'yicha tanlangan javob harfi (natija sahifalari uchun).
     */
    public static function displayLabelFor(Result $result, int $questionId, ?int $optionId, Collection $options): ?string
    {
        if ($optionId === null) {
            return null;
        }

        $order = $result->option_order_json[(string) $questionId] ?? null;
        $ordered = self::orderOptions($options, is_array($order) ? $order : null);
        $index = $ordered->search(static fn ($option): bool => (int) $option->id === $optionId);

        return $index === false ? null : self::displayLabel((int) $index);
    }
}
