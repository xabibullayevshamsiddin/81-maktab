<?php

namespace App\Http\Controllers;

use App\Exceptions\ExamAccessDeniedException;
use App\Exceptions\ExamResourceMismatchException;
use App\Exceptions\ExamStateException;
use App\Models\Answer;
use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use App\Models\Result;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Services\Exams\ExamAttemptPlanner;
use App\Services\TelegramService;

class ExamController extends Controller
{
    /** Shu miqdorga yetsa qoidabuzarlik: avtomatik 0 ball, yiqildi. */
    private const RULE_VIOLATION_DISQUALIFY_THRESHOLD = 5;

    public function index(Request $request)
    {
        $user = $request->user()->loadMissing('roleRelation');

        // Faol imtihonlar ro'yxati — cache (5 daqiqa). Kalit public_exams namespace
        // versiyasiga bog'langan, shuning uchun imtihon yaratilishi/faollashishi
        // (forget_public_exam_caches) ro'yxatni darhol yangilaydi.
        $examsCacheKey = 'public.exams.active.v'.cache_namespace_version('public_exams');

        $exams = Cache::remember($examsCacheKey, now()->addMinutes(5), function () {
            return Exam::query()
                ->where('is_active', true)
                ->latest('id')
                ->get();
        });

        $resultByExam = Result::query()
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('exam_id');

        // Admin/teacher uchun barcha imtihonlar ko'rinadi, oddiy foydalanuvchi uchun limit to'lganlari yashiriladi
        if (! $user->isAdmin() && ! $user->isSuperAdmin()) {
            $exams = $exams->filter(function (Exam $exam) use ($resultByExam) {
                // Agar foydalanuvchi allaqachon imtihonni boshlagan bo'lsa, ko'rinadi
                if ($resultByExam->has($exam->id)) {
                    return true;
                }
                // Limit o'tgan bo'lsa, yashiriladi
                return ! $exam->isParticipantLimitReached();
            })->values();
        }

        $hasRestrictedExams = $exams->contains(
            fn (Exam $exam) => ! $exam->allowsUser($user) && ! $resultByExam->has($exam->id)
        );

        // Teacher/admin rolidagi ota-onalar imtihon topshira oladi
        $isParent = $user->isParentOnly();

        return view('exam.index', compact('exams', 'resultByExam', 'user', 'hasRestrictedExams', 'isParent'));
    }

    public function startPage(Request $request, Exam $exam)
    {
        if ($request->user()->isParentOnly()) {
            return redirect()->route('exam.index')
                ->with('error', 'Ota-onalar imtihon topshira olmaydi.')
                ->with('toast_type', 'error');
        }

        if (! $exam->is_active) {
            throw new ExamResourceMismatchException('Faol imtihon topilmadi.');
        }

        $existing = Result::query()
            ->where('exam_id', $exam->id)
            ->where('user_id', $request->user()->id)
            ->first();

        // Agar foydalanuvchi allaqachon imtihonni boshlagan bo'lsa, limit tekshirilmaydi
        if (! $existing && $exam->isParticipantLimitReached()) {
            return redirect()
                ->route('exam.index')
                ->with('error', "Bu imtihon uchun ishtirokchilar limiti to'lgan ({$exam->max_participants} ta).")
                ->with('toast_type', 'error');
        }

        if (! $exam->allowsUser($request->user()) && ! $existing) {
            return redirect()
                ->route('exam.index')
                ->with('error', "Bu imtihon sizning sinfingiz uchun emas.")
                ->with('toast_type', 'error');
        }

        return view('exam.start', [
            'exam' => $exam,
            'existing' => $existing,
            'canStartNow' => $exam->isOpenForStarting($request->user()),
        ]);
    }

    public function start(Request $request, Exam $exam)
    {
        if ($request->user()->isParentOnly()) {
            return redirect()->route('exam.index')
                ->with('error', 'Ota-onalar imtihon topshira olmaydi.')
                ->with('toast_type', 'error');
        }

        $existing = Result::query()
            ->where('exam_id', $exam->id)
            ->where('user_id', $request->user()->id)
            ->first();

        // Agar foydalanuvchi allaqachon imtihonni boshlagan bo'lsa, limit tekshirilmaydi
        if (! $existing && $exam->isParticipantLimitReached()) {
            return redirect()
                ->route('exam.index')
                ->with('error', "Bu imtihon uchun ishtirokchilar limiti to'lgan ({$exam->max_participants} ta).")
                ->with('toast_type', 'error');
        }

        if ($redirect = $this->ensureExamAvailable($exam, $existing, $request->user())) {
            return $redirect;
        }

        if ($existing) {
            if ($existing->status === 'submitted' || $existing->status === 'expired') {
                return redirect()->route('exam.result.show', $existing);
            }

            return redirect()->route('exam.session', $existing);
        }

        if (! $exam->allowsUser($request->user())) {
            return redirect()
                ->route('exam.index')
                ->with('error', "Bu imtihon sizning sinfingiz uchun emas.")
                ->with('toast_type', 'error');
        }

        $plan = app(ExamAttemptPlanner::class)->plan($exam);
        $questionIds = $plan['question_ids'];
        if ($questionIds === []) {
            throw new ExamStateException("Bu imtihonda savollar yo'q.");
        }

        $startedAt = now();
        $expiresAt = (clone $startedAt)->addMinutes((int) $exam->duration_minutes);

        try {
            $result = Result::query()->create([
                'exam_id' => $exam->id,
                'user_id' => $request->user()->id,
                'user_grade' => $request->user()->grade,
                'variant' => $plan['variant'],
                'question_order_json' => $questionIds,
                'option_order_json' => $plan['option_order'] === [] ? null : $plan['option_order'],
                'total_questions' => count($questionIds),
                'points_max' => (int) $exam->total_points,
                'started_at' => $startedAt,
                'expires_at' => $expiresAt,
                'status' => 'started',
            ]);

            Log::info('exam.started', [
                'exam_id' => (int) $exam->id,
                'result_id' => (int) $result->id,
                'user_id' => (int) $request->user()->id,
                'question_count' => count($questionIds),
                'variant' => $plan['variant'],
            ]);
        } catch (QueryException $e) {
            $concurrentResult = Result::query()
                ->where('exam_id', $exam->id)
                ->where('user_id', $request->user()->id)
                ->first();

            if ($concurrentResult) {
                Log::warning('exam.start.concurrent_result_reused', [
                    'exam_id' => (int) $exam->id,
                    'result_id' => (int) $concurrentResult->id,
                    'user_id' => (int) $request->user()->id,
                    'status' => (string) $concurrentResult->status,
                ]);

                if ($concurrentResult->status === 'submitted' || $concurrentResult->status === 'expired') {
                    return redirect()->route('exam.result.show', $concurrentResult);
                }

                return redirect()->route('exam.session', $concurrentResult);
            }

            throw $e;
        }

        return redirect()->route('exam.session', $result);
    }

    public function session(Request $request, Result $result)
    {
        $this->authorizeResult($request, $result);

        if ($result->status !== 'started') {
            return redirect()->route('exam.result.show', $result);
        }

        if ($this->isExpired($result)) {
            $this->finalizeResult($result, true);

            return redirect()->route('exam.result.show', $result);
        }

        $result->refresh();
        if (
            $result->status === 'started'
            && (int) $result->rule_violation_count >= self::RULE_VIOLATION_DISQUALIFY_THRESHOLD
        ) {
            $this->finalizeResult($result, false);

            return redirect()->route('exam.result.show', $result->fresh());
        }

        $questionIds = collect($result->question_order_json ?? [])->map(fn ($id) => (int) $id)->all();
        if ($questionIds === []) {
            throw new ExamStateException('Savollar tartibi topilmadi.');
        }

        $questions = Question::query()
            ->whereIn('id', $questionIds)
            ->with(['options' => fn ($q) => $q->orderBy('label')])
            ->get()
            ->keyBy('id');

        // Har bir o'quvchiga javoblar o'z (aralashtirilgan) tartibida ko'rsatiladi.
        $optionOrder = (array) ($result->option_order_json ?? []);
        foreach ($questions as $question) {
            $question->setRelation('options', ExamAttemptPlanner::orderOptions(
                $question->options,
                $optionOrder[(string) $question->id] ?? null
            ));
        }

        $orderedQuestions = collect($questionIds)
            ->map(fn ($id) => $questions->get($id))
            ->filter()
            ->values();

        $answerMap = Answer::query()
            ->where('result_id', $result->id)
            ->get(['question_id', 'option_id', 'text_answer'])
            ->keyBy('question_id');

        $result->load('exam');

        return response()
            ->view('exam.session', compact('result', 'orderedQuestions', 'answerMap'))
            ->header('Cache-Control', 'private, no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache');
    }

    public function answer(Request $request, Result $result)
    {
        $this->authorizeResult($request, $result);

        if ($result->status !== 'started' || $this->isExpired($result)) {
            $this->finalizeResult($result, true);

            return response()->json(['ok' => false, 'message' => "Imtihon vaqti tugagan."], 422);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'integer'],
            'option_id' => ['nullable', 'integer'],
            'text_answer' => ['nullable', 'string', 'max:12000'],
        ]);

        $questionId = (int) $validated['question_id'];

        $order = collect($result->question_order_json ?? [])->map(fn ($id) => (int) $id);
        if (! $order->contains($questionId)) {
            throw new ExamAccessDeniedException("Ushbu savol sizning imtihon tartibingizga tegishli emas.");
        }

        $question = Question::query()->findOrFail($questionId);

        if ($question->isTextType()) {
            $textAnswer = trim((string) ($validated['text_answer'] ?? ''));

            if ($textAnswer === '') {
                Answer::query()
                    ->where('result_id', $result->id)
                    ->where('question_id', $questionId)
                    ->delete();

                return response()->json(['ok' => true, 'answered' => false]);
            }

            Answer::query()->updateOrCreate(
                [
                    'result_id' => $result->id,
                    'question_id' => $questionId,
                ],
                [
                    'option_id' => null,
                    'text_answer' => $textAnswer,
                    'is_correct_override' => null,
                    'answered_at' => now(),
                ]
            );

            return response()->json(['ok' => true, 'answered' => true]);
        }

        $optionId = (int) ($validated['option_id'] ?? 0);
        if ($optionId <= 0) {
            throw new ExamStateException('Variant tanlanmadi.');
        }

        $option = Option::query()
            ->where('id', $optionId)
            ->where('question_id', $questionId)
            ->firstOrFail();

        Answer::query()->updateOrCreate(
            [
                'result_id' => $result->id,
                'question_id' => $questionId,
            ],
            [
                'option_id' => $option->id,
                'text_answer' => null,
                'is_correct_override' => null,
                'answered_at' => now(),
            ]
        );

        return response()->json(['ok' => true]);
    }

    public function reportViolation(Request $request, Result $result): JsonResponse
    {
        $this->authorizeResult($request, $result);
        $reason = Str::limit((string) $request->input('reason', 'generic'), 80, '');

        if ($result->status !== 'started') {
            return response()->json([
                'disqualified' => false,
                'redirect' => route('exam.result.show', $result),
            ]);
        }

        if ($this->isExpired($result)) {
            $this->finalizeResult($result, true);

            return response()->json([
                'disqualified' => false,
                'redirect' => route('exam.result.show', $result->fresh()),
            ]);
        }

        return DB::transaction(function () use ($result, $reason): JsonResponse {
            $row = Result::query()->whereKey($result->id)->lockForUpdate()->firstOrFail();

            if ($row->status !== 'started') {
                return response()->json([
                    'disqualified' => false,
                    'redirect' => route('exam.result.show', $row),
                ]);
            }

            if ($this->isExpired($row)) {
                $this->finalizeResult($row, true);

                return response()->json([
                    'disqualified' => false,
                    'redirect' => route('exam.result.show', $row->fresh()),
                ]);
            }

            $row->increment('rule_violation_count');
            $row->refresh();

            $count = (int) $row->rule_violation_count;

            Log::notice('exam.rule_violation_reported', [
                'exam_id' => (int) $row->exam_id,
                'result_id' => (int) $row->id,
                'user_id' => (int) $row->user_id,
                'violation_count' => $count,
                'reason' => $reason,
            ]);

            if ($count >= self::RULE_VIOLATION_DISQUALIFY_THRESHOLD) {
                $this->finalizeResult($row, false);

                Log::warning('exam.disqualified_for_rule_violations', [
                    'exam_id' => (int) $row->exam_id,
                    'result_id' => (int) $row->id,
                    'user_id' => (int) $row->user_id,
                    'violation_count' => $count,
                    'reason' => $reason,
                ]);

                return response()->json([
                    'disqualified' => true,
                    'count' => $count,
                    'redirect' => route('exam.result.show', $row->fresh()),
                ]);
            }

            return response()->json([
                'disqualified' => false,
                'count' => $count,
            ]);
        });
    }

    public function submit(Request $request, Result $result)
    {
        $this->authorizeResult($request, $result);

        if ($result->status !== 'started') {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'ok' => true,
                    'redirect' => route('exam.result.show', $result),
                    'passed' => (isset($result->passed) ? (bool)$result->passed : null),
                    'score_raw' => $result->points_earned
                ]);
            }
            return redirect()->route('exam.result.show', $result);
        }

        $this->finalizeResult($result, $this->isExpired($result));
        $fresh = $result->fresh();

        // Telegram'ga natija xabarini yuborish — JSON yoki redirect har ikkala holatda ham
        $this->sendExamResultNotification($fresh);

        if ($request->user()) {
            app(\App\Services\DailyTaskService::class)->recordAutoProgress(
                $request->user(),
                \App\Models\DailyTask::TYPE_TAKE_EXAM,
                (int) $fresh->exam_id
            );
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'redirect' => route('exam.result.show', $fresh),
                'passed' => (isset($fresh->passed) ? (bool)$fresh->passed : null),
                'score_raw' => $fresh->points_earned
            ]);
        }

        // 303: POST → GET; brauzer tarixida imtihon sessiyasiga "qayta yuborish" chalkashmasin
        return redirect()->route('exam.result.show', $fresh, 303)
            ->with('success', 'Imtihon yakunlandi.');
    }

    /**
     * Imtihon natijasini Telegram'ga xabar qilish.
     */
    private function sendExamResultNotification(Result $result): void
    {
        try {
            $user = \App\Models\User::find($result->user_id);
            if (! $user || ! $user->telegram_chat_id) {
                return;
            }

            $exam = Exam::find($result->exam_id);
            $examTitle = $exam?->title ?? 'Noma\'lum imtihon';
            $score = $result->points_earned ?? 0;
            $maxScore = $result->points_max ?? 0;
            $passed = $result->passed;
            $correctCount = $result->score ?? 0;
            $totalQuestions = $result->total_questions ?? 0;
            $statusEmoji = $passed === true ? '✅' : ($passed === false ? '❌' : '⏳');
            $statusText = $passed === true ? 'O\'tdi' : ($passed === false ? 'Yiqildi' : 'Kutilmoqda');

            $text = "📊 <b>Imtihon natijasi</b>\n\n"
                ."📝 Imtihon: <b>".htmlspecialchars($examTitle)."</b>\n"
                ."{$statusEmoji} Natija: <b>{$statusText}</b>\n"
                ."📈 Ball: <b>{$score}</b> / {$maxScore}\n"
                ."✅ To\'g\'ri: <b>{$correctCount}</b> / {$totalQuestions}\n"
                ."\n📅 Sana: <b>".($result->submitted_at?->format('d.m.Y H:i') ?? now()->format('d.m.Y H:i'))."</b>";

            $telegram = app(TelegramService::class);
            $telegram->sendMessage((int) $user->telegram_chat_id, $text);

            // Ota-onaga faqat yakuniy natija tayyor bo'lsa yuboriladi
            // ("Kutilmoqda" holatda YO'Q — matnli javoblar tekshirilgach
            // GradeTextAnswerAction::sendGradingNotification() o'zi yuboradi)
            if ($passed !== null) {
                $user->notifyLinkedParents($text);
            }
        } catch (\Throwable $e) {
            Log::error('Telegram exam result notification failed', [
                'result_id' => $result->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function finalizeResult(Result $result, bool $expired): void
    {
        if ($result->status !== 'started') {
            return;
        }

        DB::transaction(function () use ($result, $expired): void {
            $row = Result::query()->whereKey($result->id)->lockForUpdate()->firstOrFail();

            if ($row->status !== 'started') {
                return;
            }

            $exam = Exam::query()->find($row->exam_id);
            $maxPoints = (int) ($exam?->total_points ?? $row->points_max ?? 0);

            if ((int) $row->rule_violation_count >= self::RULE_VIOLATION_DISQUALIFY_THRESHOLD) {
                $row->update([
                    'score' => 0,
                    'points_earned' => 0,
                    'points_max' => $maxPoints > 0 ? $maxPoints : null,
                    'passed' => false,
                    'submitted_at' => now(),
                    'status' => $expired ? 'expired' : 'submitted',
                ]);

                return;
            }

            $answers = Answer::query()
                ->where('result_id', $row->id)
                ->with(['option:id,is_correct', 'question:id,points,question_type'])
                ->get();

            $correctCount = 0;
            $pointsEarned = 0;
            $hasPendingManualReview = false;
            foreach ($answers as $a) {
                if ($a->question?->isTextType()) {
                    if ($a->is_correct_override === null && filled($a->text_answer)) {
                        $hasPendingManualReview = true;
                        continue;
                    }

                    if ($a->isCorrectAnswer()) {
                        $correctCount++;
                        $pointsEarned += (int) ($a->question?->points ?? 0);
                    }

                    continue;
                }

                if ($a->option?->is_correct) {
                    $correctCount++;
                    $pointsEarned += (int) ($a->question?->points ?? 0);
                }
            }

            $passing = (int) ($exam?->passing_points ?? 0);
            $passed = $hasPendingManualReview
                ? null
                : ($passing > 0 ? $pointsEarned >= $passing : true);

            $row->update([
                'score' => $correctCount,
                'points_earned' => $pointsEarned,
                'points_max' => $maxPoints > 0 ? $maxPoints : null,
                'passed' => $passed,
                'submitted_at' => now(),
                'status' => $expired ? 'expired' : 'submitted',
            ]);

            Log::info('exam.finalized', [
                'exam_id' => (int) $row->exam_id,
                'result_id' => (int) $row->id,
                'user_id' => (int) $row->user_id,
                'expired' => $expired,
                'score' => (int) $correctCount,
                'points_earned' => (int) $pointsEarned,
                'passed' => $passed,
            ]);
        });
    }

    private function isExpired(Result $result): bool
    {
        return now()->greaterThan($result->expires_at);
    }

    /**
     * @return RedirectResponse|null
     */
    private function ensureExamAvailable(Exam $exam, ?Result $existing = null, $user = null)
    {
        if (! $exam->is_active) {
            throw new ExamResourceMismatchException('Faol imtihon topilmadi.');
        }

        if ($existing && $existing->status === 'started') {
            return null;
        }

        if (! $exam->isOpenForStarting($user)) {
            $dateLabel = $exam->availableFromLabel() ?? '';

            return redirect()
                ->route('exam.index')
                ->with('error', $dateLabel !== ''
                    ? "Bu imtihonni {$dateLabel} dan boshlash mumkin (shu kundan)."
                    : 'Bu imtihon hozircha boshlash uchun ochilmagan.')
                ->with('toast_type', 'error');
        }

        return null;
    }

    private function authorizeResult(Request $request, Result $result): void
    {
        if ((int) $result->user_id !== (int) $request->user()->id) {
            throw new ExamAccessDeniedException();
        }
    }
}
