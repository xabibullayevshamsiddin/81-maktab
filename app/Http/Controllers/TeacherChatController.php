<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\TeacherChatMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TeacherChatController extends Controller
{
    private const MAX_INITIAL_MESSAGES = 60;

    private const ALLOWED_EXTENSIONS = [
        'webm', 'ogg', 'oga', 'mp4', 'm4a', 'mp3', 'wav', 'aac',
    ];

    private const EXTENSION_MIME_MAP = [
        'webm' => 'audio/webm',
        'ogg' => 'audio/ogg',
        'oga' => 'audio/ogg',
        'mp4' => 'audio/mp4',
        'm4a' => 'audio/mp4',
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'aac' => 'audio/aac',
    ];

    public function index(Request $request)
    {
        $user = $request->user()->loadMissing('roleRelation');
        $teacherChatReady = TeacherChatMessage::schemaReady();
        $teacherChatCount = $teacherChatReady ? TeacherChatMessage::query()->count() : 0;

        $colleagues = User::query()
            ->where('is_active', true)
            ->whereHas('roleRelation', fn ($q) => $q->whereIn('name', [
                Role::NAME_TEACHER,
                Role::NAME_ADMIN,
                Role::NAME_SUPER_ADMIN,
            ]))
            ->with('roleRelation:id,name,label')
            ->orderBy('name')
            ->limit(60)
            ->get(['id', 'name', 'first_name', 'last_name', 'avatar', 'role_id']);

        $teacherColleaguesCount = $colleagues->count();

        return view('teacher.chat', compact(
            'user',
            'teacherChatReady',
            'teacherChatCount',
            'teacherColleaguesCount',
            'colleagues'
        ));
    }

    public function messages(Request $request): JsonResponse
    {
        if (! TeacherChatMessage::schemaReady()) {
            return response()->json([
                'schema_ready' => false,
                'messages' => [],
                'last_id' => 0,
                'colleagues_count' => 0,
            ]);
        }

        $afterId = max(0, (int) $request->query('after', 0));
        $currentUser = $request->user()->loadMissing('roleRelation');

        $query = TeacherChatMessage::query()
            ->with([
                'user:id,name,first_name,last_name,avatar,role_id',
                'user.roleRelation:id,name,label',
                'replyTo:id,user_id,body,voice_path,voice_duration',
                'replyTo.user:id,name,first_name,last_name',
            ]);

        if ($afterId > 0) {
            $query->where('id', '>', $afterId)->orderBy('id')->limit(60);
            $messages = $query->get();
        } else {
            $messages = $query->latest('id')->limit(self::MAX_INITIAL_MESSAGES)->get()->reverse()->values();
        }

        $lastId = $messages->isNotEmpty()
            ? (int) $messages->last()->id
            : $afterId;

        $colleaguesCount = User::query()
            ->where('is_active', true)
            ->whereHas('roleRelation', fn ($q) => $q->whereIn('name', [
                Role::NAME_TEACHER,
                Role::NAME_ADMIN,
                Role::NAME_SUPER_ADMIN,
            ]))
            ->count();

        return response()->json([
            'schema_ready' => true,
            'messages' => $messages->map(fn (TeacherChatMessage $m) => $this->serializeMessage($m, $currentUser))->values(),
            'last_id' => $lastId,
            'colleagues_count' => $colleaguesCount,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        if (! TeacherChatMessage::schemaReady()) {
            return response()->json(['message' => 'Ustozlar chati jadvali hali tayyor emas.'], 503);
        }

        $validated = $request->validate([
            'body' => ['nullable', 'string', 'max:1500'],
            'reply_to_id' => ['nullable', 'integer', 'exists:teacher_chat_messages,id'],
            'voice' => ['nullable', 'file', 'max:5120'],
            'voice_duration' => ['nullable', 'integer', 'min:0', 'max:300'],
        ], [
            'body.max' => 'Xabar matni 1500 belgidan oshmasligi kerak.',
            'voice.max' => 'Ovozli xabar hajmi 5 MB dan oshmasligi kerak.',
        ]);

        $body = trim((string) ($validated['body'] ?? ''));
        $voiceFile = $request->file('voice');

        if ($body === '' && ! $voiceFile) {
            throw ValidationException::withMessages([
                'body' => 'Matn yozing yoki ovozli xabar yuboring.',
            ]);
        }

        $voicePath = null;
        $voiceMime = null;
        $voiceDuration = null;
        $voiceSize = null;

        if ($voiceFile) {
            $ext = strtolower((string) $voiceFile->getClientOriginalExtension());
            $clientMime = strtolower((string) $voiceFile->getClientMimeType());
            $baseClientMime = trim(explode(';', $clientMime)[0]);

            if ($ext === '' || ! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                $ext = $this->extensionFromMime($baseClientMime);
            }

            if ($ext === '' || ! in_array($ext, self::ALLOWED_EXTENSIONS, true)) {
                throw ValidationException::withMessages([
                    'voice' => 'Faqat audio formatdagi ovozli xabarlarni yuborish mumkin (webm, ogg, mp4, m4a, mp3, wav).',
                ]);
            }

            $detectedMime = strtolower((string) ($voiceFile->getMimeType() ?? ''));
            $allowedDetectedPrefixes = ['audio/', 'video/webm', 'video/mp4', 'application/ogg', 'application/octet-stream', 'inode/x-empty', 'application/x-empty'];
            $mimeOk = $detectedMime === '';
            foreach ($allowedDetectedPrefixes as $prefix) {
                if (str_starts_with($detectedMime, $prefix)) {
                    $mimeOk = true;
                    break;
                }
            }

            if (! $mimeOk) {
                throw ValidationException::withMessages([
                    'voice' => 'Yuklangan fayl audio formatida emas.',
                ]);
            }

            $dir = 'teacher-chat/'.now()->format('Y-m');
            $filename = Str::uuid()->toString().'.'.$ext;
            $voicePath = Storage::disk('local')->putFileAs($dir, $voiceFile, $filename);
            $voiceMime = self::EXTENSION_MIME_MAP[$ext] ?? 'audio/webm';
            $voiceDuration = isset($validated['voice_duration']) ? (int) $validated['voice_duration'] : null;
            $voiceSize = (int) $voiceFile->getSize();
        }

        $currentUser = $request->user()->loadMissing('roleRelation');

        $message = TeacherChatMessage::query()->create([
            'user_id' => $currentUser->id,
            'reply_to_id' => $validated['reply_to_id'] ?? null,
            'body' => $body !== '' ? $body : null,
            'voice_path' => $voicePath,
            'voice_mime' => $voiceMime,
            'voice_duration' => $voiceDuration,
            'voice_size' => $voiceSize,
        ]);

        $message->load([
            'user:id,name,first_name,last_name,avatar,role_id',
            'user.roleRelation:id,name,label',
            'replyTo:id,user_id,body,voice_path,voice_duration',
            'replyTo.user:id,name,first_name,last_name',
        ]);

        return response()->json([
            'ok' => true,
            'message' => $this->serializeMessage($message, $currentUser),
        ], 201);
    }

    public function voice(TeacherChatMessage $message)
    {
        if (! $message->voice_path || ! Storage::disk('local')->exists($message->voice_path)) {
            abort(404);
        }

        $fullPath = Storage::disk('local')->path($message->voice_path);

        return response()->file($fullPath, [
            'Content-Type' => $message->voice_mime ?: 'audio/webm',
            'Cache-Control' => 'private, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Request $request, TeacherChatMessage $message): JsonResponse
    {
        $user = $request->user();
        $canDelete = (int) $message->user_id === (int) $user->id || $user->isAdmin();

        abort_unless($canDelete, 403);

        $id = $message->id;
        $message->delete();

        return response()->json([
            'ok' => true,
            'deleted_id' => $id,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function serializeMessage(TeacherChatMessage $m, User $currentUser): array
    {
        $author = $m->user;
        $authorName = $author ? ($author->buildNameFromParts() ?: $author->name) : 'Ustoz';
        $roleName = (string) ($author?->roleRelation?->name ?? 'teacher');
        $isMine = (int) $m->user_id === (int) $currentUser->id;

        $replyPayload = null;
        if ($m->replyTo) {
            $replyAuthor = $m->replyTo->user
                ? ($m->replyTo->user->buildNameFromParts() ?: $m->replyTo->user->name)
                : 'Ustoz';
            $replyPayload = [
                'id' => $m->replyTo->id,
                'user_name' => $replyAuthor,
                'preview' => $m->replyTo->body
                    ? Str::limit($m->replyTo->body, 70)
                    : ($m->replyTo->hasVoice() ? 'Ovozli xabar' : ''),
            ];
        }

        return [
            'id' => $m->id,
            'user_id' => (int) $m->user_id,
            'user_name' => $authorName,
            'user_initial' => mb_strtoupper(mb_substr(trim($authorName), 0, 1) ?: 'U'),
            'avatar_url' => ($author && $author->avatar) ? app_storage_asset($author->avatar) : null,
            'role' => $roleName,
            'role_label' => $author ? $author->localizedRoleLabel($roleName) : 'O‘qituvchi',
            'body' => $m->body,
            'has_voice' => $m->hasVoice(),
            'voice_url' => $m->hasVoice() ? route('teacher.chat.voice', $m) : null,
            'voice_mime' => $m->voice_mime,
            'voice_duration' => $m->voice_duration,
            'reply_to' => $replyPayload,
            'is_mine' => $isMine,
            'can_delete' => $isMine || $currentUser->isAdmin(),
            'time' => $m->created_at?->format('H:i'),
            'date' => $m->created_at?->format('d.m.Y'),
        ];
    }

    private function extensionFromMime(string $mime): string
    {
        return match ($mime) {
            'audio/webm', 'video/webm' => 'webm',
            'audio/ogg', 'application/ogg' => 'ogg',
            'audio/mp4', 'audio/x-m4a', 'video/mp4' => 'm4a',
            'audio/mpeg', 'audio/mp3' => 'mp3',
            'audio/wav', 'audio/x-wav' => 'wav',
            'audio/aac' => 'aac',
            default => '',
        };
    }
}
