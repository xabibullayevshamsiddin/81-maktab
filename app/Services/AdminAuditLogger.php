<?php

namespace App\Services;

use App\Models\AdminAuditLog;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\DonationRequest;
use App\Models\Exam;
use App\Models\FeatureRequest;
use App\Models\Guide;
use App\Models\GuideCategory;
use App\Models\Post;
use App\Models\Question;
use App\Models\Result;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\SystemErrorLog;
use App\Models\Teacher;
use App\Models\TeacherComment;
use App\Models\TelegramChannelPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin, Super Admin, Muharrir va Moderatorlarning barcha muhim xatti-harakatlarini
 * inson o'qiy oladigan o'zbekcha tavsif + xavfsiz metadata bilan admin_audit_logs jadvaliga yozadi.
 */
class AdminAuditLogger
{
    private const REDACTED_KEYS = [
        '_token',
        '_method',
        'password',
        'password_confirmation',
        'current_password',
        'new_password',
        'groq_api_key',
        'gemini_api_key',
        'openai_api_key',
        'receipt',
        'receipt_content',
        'code',
    ];

    /**
     * Controller ishlashidan OLDIN marshrut modelidan ma'lumot (eski rol, ism, sarlavha) olib qolish.
     *
     * @return array<string, mixed>
     */
    public function captureBeforeSnapshot(Request $request): array
    {
        $route = $request->route();
        if (! $route) {
            return [];
        }

        $targetModel = null;
        foreach ($route->parameters() as $param) {
            if ($param instanceof Model) {
                $targetModel = $param;
                break;
            }
        }

        if (! $targetModel) {
            return [];
        }

        $snapshot = [
            'model' => $targetModel,
            'target_type' => class_basename($targetModel),
            'target_id' => $targetModel->getKey(),
            'target_label' => $this->resolveModelLabel($targetModel),
        ];

        if ($targetModel instanceof User) {
            $targetModel->loadMissing('roleRelation');
            $snapshot['old_role_id'] = $targetModel->role_id;
            $snapshot['old_role_label'] = $targetModel->role_label;
            $snapshot['old_grade'] = $targetModel->grade;
            $snapshot['old_is_active'] = (bool) $targetModel->is_active;
            $snapshot['old_donor_rank'] = $targetModel->donation_rank;
        } elseif ($targetModel instanceof DonationRequest) {
            $targetModel->loadMissing('user:id,name');
            $snapshot['donor_user_name'] = $targetModel->user?->name;
            $snapshot['donation_rank'] = $targetModel->rank;
            $snapshot['donation_amount'] = (int) $targetModel->amount;
            $snapshot['old_status'] = $targetModel->status;
        } elseif ($targetModel instanceof Course) {
            $snapshot['old_status'] = $targetModel->status;
        } elseif ($targetModel instanceof FeatureRequest) {
            $snapshot['old_status'] = $targetModel->status;
        } elseif ($targetModel instanceof SchoolClass) {
            $snapshot['old_capacity'] = $targetModel->max_students;
        }

        return $snapshot;
    }

    /**
     * So'rov tugagach audit yozuvini saqlash.
     *
     * @param  array<string, mixed>  $before
     */
    public function recordFromRequest(Request $request, Response $response, User $actor, array $before): ?AdminAuditLog
    {
        if (! AdminAuditLog::schemaReady()) {
            return null;
        }

        $statusCode = $response->getStatusCode();
        // 403/404/422/500 yoki validatsiya xatosi bilan qaytgan urinishlarni muvaffaqiyatli amal deb yozmaymiz
        if ($statusCode >= 400) {
            return null;
        }
        if ($request->hasSession() && $request->session()->has('errors')) {
            return null;
        }

        $routeName = (string) ($request->route()?->getName() ?? '');
        $method = strtoupper($request->method());

        [$category, $severity, $summary, $details] = $this->describeAction($request, $routeName, $method, $before);

        $actor->loadMissing('roleRelation');
        $userAgent = mb_substr((string) $request->userAgent(), 0, 300);

        return AdminAuditLog::create([
            'actor_id' => $actor->id,
            'actor_name' => mb_substr((string) $actor->name, 0, 160),
            'actor_role' => (string) ($actor->roleRelation?->name ?? 'admin'),
            'category' => $category,
            'action' => mb_substr($routeName !== '' ? $routeName : ($method.' '.$request->path()), 0, 120),
            'severity' => $severity,
            'summary' => mb_substr($summary, 0, 320),
            'target_type' => $before['target_type'] ?? null,
            'target_id' => isset($before['target_id']) && is_numeric($before['target_id']) ? (int) $before['target_id'] : null,
            'target_label' => isset($before['target_label']) ? mb_substr((string) $before['target_label'], 0, 200) : null,
            'method' => $method,
            'url' => mb_substr($request->fullUrl(), 0, 500),
            'status_code' => $statusCode,
            'details' => $details !== [] ? $details : null,
            'ip_address' => $request->ip(),
            'device_type' => $this->detectDevice($userAgent),
            'user_agent' => $userAgent ?: null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $before
     * @return array{0: string, 1: string, 2: string, 3: array<string, mixed>}
     */
    private function describeAction(Request $request, string $routeName, string $method, array $before): array
    {
        $target = (string) ($before['target_label'] ?? '');
        $targetId = isset($before['target_id']) ? '#'.$before['target_id'] : '';
        $targetFull = trim($target.($targetId !== '' ? " ({$targetId})" : ''));
        $payload = $this->sanitizePayload($request);

        // 1. FOYDALANUVCHILAR: Bloklash / Blokdan chiqarish / Rol o'zgartirish / O'chirish
        if ($routeName === 'user.block' || $routeName === 'admin.comments.block-user' || $routeName === 'chat.block') {
            $dur = (string) $request->input('duration', '');
            $reason = trim((string) $request->input('reason', ''));
            $summary = "{$targetFull} foydalanuvchini blokladi"
                .($dur !== '' ? " ({$dur})" : '')
                .($reason !== '' ? ' — Sabab: '.mb_substr($reason, 0, 100) : '');

            return ['users', AdminAuditLog::SEVERITY_DANGER, $summary, $payload];
        }

        if ($routeName === 'user.unblock') {
            return ['users', AdminAuditLog::SEVERITY_WARNING, "{$targetFull} foydalanuvchini blokdan chiqardi", $payload];
        }

        if ($routeName === 'user.update') {
            $parts = [];
            $severity = AdminAuditLog::SEVERITY_INFO;

            if ($request->filled('role_id') && (int) $request->input('role_id') !== (int) ($before['old_role_id'] ?? 0)) {
                $newRole = Role::query()->find((int) $request->input('role_id'));
                $oldLabel = (string) ($before['old_role_label'] ?? '—');
                $newLabel = (string) ($newRole?->label ?? '#'.$request->input('role_id'));
                $parts[] = "rolini {$oldLabel} → {$newLabel} ga o‘zgartirdi";
                $payload['old_role'] = $oldLabel;
                $payload['new_role'] = $newLabel;
                $severity = AdminAuditLog::SEVERITY_DANGER;
            }
            if ($request->exists('is_active') && (bool) $request->boolean('is_active') !== (bool) ($before['old_is_active'] ?? true)) {
                $parts[] = $request->boolean('is_active') ? 'akkauntini faollashtirdi' : 'akkauntini nofaol qildi';
                $severity = AdminAuditLog::SEVERITY_WARNING;
            }
            if ($request->exists('grade') && (string) $request->input('grade') !== (string) ($before['old_grade'] ?? '')) {
                $parts[] = 'sinfini '.($before['old_grade'] ?: '—').' → '.($request->input('grade') ?: '—').' ga o‘zgartirdi';
            }

            $detailText = $parts !== [] ? implode(', ', $parts) : 'ma’lumotlarini yangiladi';

            return ['users', $severity, "{$targetFull} foydalanuvchining {$detailText}", $payload];
        }

        if ($routeName === 'user.destroy') {
            return ['users', AdminAuditLog::SEVERITY_DANGER, "{$targetFull} foydalanuvchini tizimdan butunlay o‘chirdi", $payload];
        }

        if ($routeName === 'user.temp-password.generate') {
            return ['users', AdminAuditLog::SEVERITY_WARNING, "{$targetFull} uchun vaqtinchalik parol yaratdi", []];
        }

        if ($routeName === 'user.password-reset.send') {
            return ['users', AdminAuditLog::SEVERITY_INFO, "{$targetFull} ga parol tiklash havolasini yubordi", []];
        }

        if ($routeName === 'user.send-telegram') {
            return ['users', AdminAuditLog::SEVERITY_INFO, "{$targetFull} ga Telegram xabar yubordi", $payload];
        }

        if ($routeName === 'user.course-open.approve') {
            return ['courses', AdminAuditLog::SEVERITY_INFO, "{$targetFull} ustozning kurs ochish so‘rovini TASDIQLADI", []];
        }

        if ($routeName === 'user.course-open.reject') {
            return ['courses', AdminAuditLog::SEVERITY_WARNING, "{$targetFull} ustozning kurs ochish so‘rovini RAD ETDI", $payload];
        }

        // 2. DONATLAR & KARTA CHEKLARI
        if ($routeName === 'admin.donation-requests.review') {
            $decision = strtolower((string) $request->input('decision', $request->input('action', '')));
            $donorName = (string) ($before['donor_user_name'] ?? 'Foydalanuvchi');
            $rank = strtoupper((string) ($before['donation_rank'] ?? ''));
            $amount = number_format((int) ($before['donation_amount'] ?? 0), 0, '.', ' ');
            $note = trim((string) $request->input('note', $request->input('review_note', '')));

            $isApprove = in_array($decision, ['approve', 'approved'], true);
            $verb = $isApprove ? 'TASDIQLADI' : 'RAD ETDI / BEKOR QILDI';
            $severity = $isApprove ? AdminAuditLog::SEVERITY_WARNING : AdminAuditLog::SEVERITY_DANGER;
            $summary = "{$donorName} ning {$rank} ({$amount} so‘m) donat chekini {$verb}"
                .($note !== '' ? ' — Izoh: '.mb_substr($note, 0, 90) : '');

            $payload['donor_user'] = $donorName;
            $payload['rank'] = $rank;
            $payload['amount'] = $before['donation_amount'] ?? null;

            return ['donations', $severity, $summary, $payload];
        }

        if ($routeName === 'admin.donation-requests.analyze') {
            $donorName = (string) ($before['donor_user_name'] ?? $targetFull);

            return ['donations', AdminAuditLog::SEVERITY_INFO, "{$donorName} ning donat chekini AI orqali qayta tahlil qildi", $payload];
        }

        if ($routeName === 'admin.donors.revoke') {
            $oldRank = strtoupper((string) ($before['old_donor_rank'] ?? ''));

            return ['donations', AdminAuditLog::SEVERITY_DANGER, "{$targetFull} dan {$oldRank} donor maqomini olib tashladi", $payload];
        }

        if ($routeName === 'admin.donation-settings.update') {
            return ['donations', AdminAuditLog::SEVERITY_WARNING, 'Donat narxlari va to‘lov sozlamalarini yangiladi', $payload];
        }

        // 3. IMTIHONLAR, SAVOLLAR VA NATIJALAR
        if (str_starts_with($routeName, 'admin.exams.') || str_starts_with($routeName, 'profile.exams.')) {
            $title = (string) ($request->input('title') ?: $targetFull);
            $summary = match (true) {
                str_ends_with($routeName, '.store') && str_contains($routeName, '.questions.') => "{$targetFull} imtihoniga yangi savol qo‘shdi",
                str_ends_with($routeName, '.update') && str_contains($routeName, '.questions.') => "{$targetFull} imtihoni savolini tahrirladi",
                str_ends_with($routeName, '.destroy') && str_contains($routeName, '.questions.') => "{$targetFull} imtihonidan savolni o‘chirdi",
                str_contains($routeName, '.import.') && $method === 'POST' => "{$targetFull} imtihoniga fayldan savollar import qildi",
                str_contains($routeName, '.import.') && $method === 'PUT' => "{$targetFull} imtihoniga import qilingan savollarni saqladi",
                str_ends_with($routeName, '.grade') => "Imtihon natijasidagi ({$targetFull}) yozma javobni baholadi",
                str_ends_with($routeName, '.results.destroy') => "Imtihon natijasini ({$targetFull}) o‘chirdi",
                $method === 'POST' => "«{$title}» yangi imtihonini yaratdi",
                $method === 'DELETE' => "«{$targetFull}» imtihonini o‘chirdi",
                default => "«{$title}» imtihonini tahrirladi",
            };
            $severity = $method === 'DELETE' ? AdminAuditLog::SEVERITY_DANGER : AdminAuditLog::SEVERITY_INFO;

            return ['exams', $severity, $summary, $payload];
        }

        // 4. KURSLAR VA YOZILISHLAR
        if (str_starts_with($routeName, 'admin.courses.')) {
            $summary = match ($routeName) {
                'admin.courses.status' => "«{$targetFull}» kursi holatini «".$request->input('status').'» ga o‘zgartirdi',
                'admin.courses.update' => "«{$targetFull}» kursini tahrirladi",
                'admin.courses.destroy' => "«{$targetFull}» kursini o‘chirdi",
                'admin.courses.enrollments.approve' => "«{$targetFull}» kursiga yozilish arizasini TASDIQLADI",
                'admin.courses.enrollments.reject' => "«{$targetFull}» kursiga yozilish arizasini RAD ETDI",
                'admin.courses.enrollments.destroy' => "Kurs yozilish arizasini ({$targetFull}) o‘chirdi",
                default => "Kurs bo‘yicha amal bajardi ({$targetFull})",
            };
            $severity = $method === 'DELETE' ? AdminAuditLog::SEVERITY_DANGER
                : (str_contains($routeName, 'reject') ? AdminAuditLog::SEVERITY_WARNING : AdminAuditLog::SEVERITY_INFO);

            return ['courses', $severity, $summary, $payload];
        }

        // 5. KONTENT (Yangiliklar, Kategoriyalar, Taqvim, Video qo'llanmalar)
        if (str_starts_with($routeName, 'posts.') || str_starts_with($routeName, 'categories.') || str_starts_with($routeName, 'calendar-events.') || str_starts_with($routeName, 'admin.guides.') || str_starts_with($routeName, 'admin.guide-categories.')) {
            $itemTitle = (string) ($request->input('title') ?: $request->input('name') ?: $targetFull);
            $noun = match (true) {
                str_starts_with($routeName, 'posts.') => 'yangilik',
                str_starts_with($routeName, 'categories.') => 'kategoriya',
                str_starts_with($routeName, 'calendar-events.') => 'taqvim tadbiri',
                str_starts_with($routeName, 'admin.guide-categories.') => 'qo‘llanma toifasi',
                default => 'video qo‘llanma',
            };
            $verb = match ($method) {
                'POST' => 'qo‘shdi',
                'DELETE' => 'o‘chirdi',
                'PATCH' => 'holatini o‘zgartirdi',
                default => 'tahrirladi',
            };
            $severity = $method === 'DELETE' ? AdminAuditLog::SEVERITY_WARNING : AdminAuditLog::SEVERITY_INFO;

            return ['content', $severity, "«{$itemTitle}» ({$noun}) ni {$verb}", $payload];
        }

        // 6. USTOZLAR
        if (str_starts_with($routeName, 'teachers.')) {
            $name = (string) ($request->input('full_name') ?: $targetFull);
            $verb = $method === 'POST' ? 'qo‘shdi' : ($method === 'DELETE' ? 'o‘chirdi' : 'tahrirladi');

            return ['teachers', $method === 'DELETE' ? AdminAuditLog::SEVERITY_WARNING : AdminAuditLog::SEVERITY_INFO, "Ustoz «{$name}» ni {$verb}", $payload];
        }

        // 7. MODERATSIYA (Izohlar, Aloqa xabarlari, AI Review, Takliflar)
        if (str_starts_with($routeName, 'admin.comments.') || str_starts_with($routeName, 'admin.contact-messages.') || str_starts_with($routeName, 'admin.ai-reviews.') || str_starts_with($routeName, 'feature-requests.')) {
            $summary = match (true) {
                $routeName === 'admin.comments.update' => "Izohni ({$targetFull}) tahrirladi / tasdiqladi",
                $routeName === 'admin.comments.destroy' => "Izohni ({$targetFull}) o‘chirdi",
                $routeName === 'admin.contact-messages.read' => "Aloqa xabarini ({$targetFull}) o‘qildi deb belgiladi",
                $routeName === 'admin.contact-messages.block' => "Aloqa murojaatchisini ({$targetFull}) blokladi",
                $routeName === 'admin.contact-messages.unblock' => "Aloqa murojaatchisini ({$targetFull}) blokdan chiqardi",
                $routeName === 'admin.contact-messages.destroy' => "Aloqa xabarini ({$targetFull}) o‘chirdi",
                $routeName === 'admin.ai-reviews.destroy-unhelpful' => 'Barcha foydasiz AI javoblarini tozaladi',
                $routeName === 'admin.ai-reviews.destroy' => "AI Review yozuvini ({$targetFull}) o‘chirdi",
                $routeName === 'feature-requests.status' => "«{$targetFull}» taklifi holatini «".$request->input('status').'» ga o‘zgartirdi',
                default => "Moderatsiya amali ({$routeName})",
            };
            $severity = (str_contains($routeName, 'block') || $method === 'DELETE')
                ? AdminAuditLog::SEVERITY_WARNING
                : AdminAuditLog::SEVERITY_INFO;

            return ['moderation', $severity, $summary, $payload];
        }

        // 8. GLOBAL CHAT MODERATSIYASI
        if (str_starts_with($routeName, 'chat.')) {
            $summary = match ($routeName) {
                'chat.destroy' => "Global Chatdan xabarni ({$targetFull}) o‘chirdi",
                'chat.clear' => 'Global Chatdagi BARCHA xabarlarni tozaladi',
                'chat.user.deactivate' => "{$targetFull} akkauntini chat orqali blokladi / o‘chirdi",
                'chat.user.activate' => "{$targetFull} akkauntini chat orqali faollashtirdi",
                default => "Chat moderatsiya amali ({$routeName})",
            };
            $severity = in_array($routeName, ['chat.clear', 'chat.user.deactivate'], true)
                ? AdminAuditLog::SEVERITY_DANGER
                : AdminAuditLog::SEVERITY_WARNING;

            return ['chat', $severity, $summary, $payload];
        }

        // 9. MAKTAB SINFLARI
        if (str_starts_with($routeName, 'admin.school-classes.')) {
            $summary = match ($routeName) {
                'admin.school-classes.store' => 'Yangi sinf qo‘shdi: '.($request->input('grade_number').'-'.$request->input('section')),
                'admin.school-classes.destroy' => "«{$targetFull}» sinfini o‘chirdi / tarqatdi",
                'admin.school-classes.promote' => 'Barcha sinflarni yangi o‘quv yiliga o‘tkazishni ishga tushirdi',
                'admin.school-classes.update-capacity' => "«{$targetFull}» sinfi sig‘imini ".($request->input('max_students') ?: 'cheksiz').' ga o‘zgartirdi',
                'admin.school-classes.activate' => "«{$targetFull}» sinfini qayta faollashtirdi",
                default => "Sinflar boshqaruvi amali ({$targetFull})",
            };
            $severity = in_array($routeName, ['admin.school-classes.destroy', 'admin.school-classes.promote'], true)
                ? AdminAuditLog::SEVERITY_DANGER
                : AdminAuditLog::SEVERITY_INFO;

            return ['classes', $severity, $summary, $payload];
        }

        // 10. TELEGRAM KANAL
        if (str_starts_with($routeName, 'admin.telegram-channel.')) {
            $summary = match ($routeName) {
                'admin.telegram-channel.link' => 'Telegram kanalni uladi ('.$request->input('channel').')',
                'admin.telegram-channel.accept-pending' => 'Kutilayotgan Telegram kanal ulanishini tasdiqladi',
                'admin.telegram-channel.unlink' => 'Telegram kanalni uzdi',
                'admin.telegram-channel.update' => 'Telegram kanal avto-import sozlamalarini yangiladi',
                'admin.telegram-channel.webhook' => 'Telegram webhookni qayta sozladi',
                'admin.telegram-channel.reimport' => "Telegram kanal postini ({$targetFull}) qayta import qildi",
                'admin.telegram-channel.remove' => "Telegram kanal postini ({$targetFull}) saytdan olib tashladi",
                default => "Telegram kanal amali ({$routeName})",
            };

            return ['telegram', $routeName === 'admin.telegram-channel.unlink' ? AdminAuditLog::SEVERITY_DANGER : AdminAuditLog::SEVERITY_INFO, $summary, $payload];
        }

        // 11. ANALITIKA
        if (str_starts_with($routeName, 'admin.analytics.')) {
            $summary = match ($routeName) {
                'admin.analytics.errors.resolve' => "Tizim xatoligi ({$targetFull}) holatini o‘zgartirdi",
                'admin.analytics.errors.destroy' => "Tizim xatoligi yozuvini ({$targetFull}) o‘chirdi",
                'admin.analytics.errors.clear-resolved' => 'Hal qilingan tizim xatoliklarini tozaladi',
                default => "Analitika amali ({$routeName})",
            };

            return ['analytics', AdminAuditLog::SEVERITY_INFO, $summary, $payload];
        }

        // 12. TIZIM VA SOZLAMALAR
        if (str_starts_with($routeName, 'admin.settings.')) {
            $summary = match ($routeName) {
                'admin.settings.update' => 'Sayt asosiy sozlamalarini yangiladi',
                'admin.settings.migrate' => 'Ma’lumotlar bazasi migratsiyasini ishga tushirdi',
                'admin.settings.broadcast-telegram' => 'Telegram / Sayt orqali ommaviy e’lon yubordi',
                'admin.settings.announcement.deactivate' => 'Sayt banner e’lonini o‘chirdi',
                'admin.settings.page-locks.lock' => 'Sahifani vaqtincha blokladi: '.$request->input('page'),
                'admin.settings.page-locks.unlock' => 'Sahifani blokdan chiqardi: '.$request->input('page'),
                'admin.settings.telegram-test-admin' => 'Super Admin Telegram test xabarini yubordi',
                default => "Tizim sozlamalari amali ({$routeName})",
            };
            $severity = in_array($routeName, ['admin.settings.migrate', 'admin.settings.page-locks.lock', 'admin.settings.broadcast-telegram'], true)
                ? AdminAuditLog::SEVERITY_WARNING
                : AdminAuditLog::SEVERITY_INFO;

            return ['system', $severity, $summary, $payload];
        }

        // Fallback (har qanday boshqa kelajakdagi admin marshrutlari ham avtomatik yoziladi!)
        $fallbackSummary = trim("{$method} /{$request->path()}".($targetFull !== '' ? " ({$targetFull})" : ''));

        return ['system', $method === 'DELETE' ? AdminAuditLog::SEVERITY_WARNING : AdminAuditLog::SEVERITY_INFO, $fallbackSummary, $payload];
    }

    private function resolveModelLabel(Model $model): string
    {
        return match (true) {
            $model instanceof User => (string) ($model->name ?: $model->email ?: '#'.$model->id),
            $model instanceof Post,
            $model instanceof Course,
            $model instanceof Exam,
            $model instanceof Guide,
            $model instanceof CalendarEvent,
            $model instanceof FeatureRequest => (string) ($model->title ?? '#'.$model->id),
            $model instanceof Teacher => (string) ($model->full_name ?? '#'.$model->id),
            $model instanceof Category,
            $model instanceof GuideCategory,
            $model instanceof SchoolClass => (string) ($model->display_name ?? $model->name ?? '#'.$model->id),
            $model instanceof ContactMessage => (string) ($model->name ?? '#'.$model->id),
            $model instanceof DonationRequest => 'Donat chek #'.$model->id,
            $model instanceof CourseEnrollment => 'Yozilish #'.$model->id,
            $model instanceof Result => 'Natija #'.$model->id,
            $model instanceof Question => mb_substr((string) ($model->body ?? 'Savol #'.$model->id), 0, 80),
            $model instanceof Comment,
            $model instanceof TeacherComment => mb_substr((string) ($model->body ?? 'Izoh #'.$model->id), 0, 80),
            $model instanceof ChatMessage => mb_substr((string) ($model->body ?: '[Stiker]'), 0, 80),
            $model instanceof SystemErrorLog => $model->shortClass().' #'.$model->id,
            $model instanceof TelegramChannelPost => 'Kanal post #'.$model->message_id,
            default => class_basename($model).' #'.$model->getKey(),
        };
    }

    /**
     * @return array<string, mixed>
     */
    private function sanitizePayload(Request $request): array
    {
        $raw = $request->except(self::REDACTED_KEYS);
        $clean = [];

        foreach ($raw as $key => $val) {
            $keyLower = strtolower((string) $key);
            if (str_contains($keyLower, 'password') || str_contains($keyLower, 'secret') || str_contains($keyLower, 'token') || str_contains($keyLower, 'api_key')) {
                continue;
            }
            if ($val instanceof \Illuminate\Http\UploadedFile) {
                $clean[$key] = '[Fayl: '.$val->getClientOriginalName().']';
            } elseif (is_string($val)) {
                $clean[$key] = mb_substr($val, 0, 240);
            } elseif (is_scalar($val) || is_null($val)) {
                $clean[$key] = $val;
            } elseif (is_array($val)) {
                $clean[$key] = count($val) <= 10 ? $val : ['count' => count($val)];
            }
        }

        return $clean;
    }

    private function detectDevice(?string $userAgent): string
    {
        if (! $userAgent) {
            return 'desktop';
        }
        $lower = strtolower($userAgent);
        if (str_contains($lower, 'tablet') || str_contains($lower, 'ipad')) {
            return 'tablet';
        }
        if (str_contains($lower, 'mobile') || str_contains($lower, 'android') || str_contains($lower, 'iphone')) {
            return 'mobile';
        }

        return 'desktop';
    }
}
