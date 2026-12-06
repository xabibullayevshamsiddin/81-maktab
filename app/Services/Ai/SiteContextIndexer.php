<?php

namespace App\Services\Ai;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Donation;
use App\Models\Exam;
use App\Models\FeatureRequest;
use App\Models\Guide;
use App\Models\Post;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\SiteAnnouncement;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SiteContextIndexer
{
    /** @var array<string, bool> */
    private array $tableExists = [];

    /**
     * Saytning joriy holati uchun jonli raqamli barmoq izi (fingerprint).
     * Bazadagi har qanday yangilik, kurs, ustoz, imtihon, tadbir, sinf, e'lon yoki sozlama
     * o'zgargan zahoti ushbu xesh ham darhol yangilanadi (0 soniya kechikish).
     */
    public function fingerprint(?User $user = null): string
    {
        $publicState = $this->publicFingerprint();

        if (! $user) {
            return $publicState;
        }

        $userParts = [
            'public' => $publicState,
            'uid' => (int) $user->id,
            'u_upd' => (string) ($user->updated_at ?? ''),
            'role' => (string) $user->role,
            'grade' => (string) ($user->grade ?? ''),
            'parent' => $user->isParent() ? '1' : '0',
            'donor' => $user->isDonor() ? (string) $user->donation_rank : '',
        ];

        if ($this->hasTable('results')) {
            $resAgg = DB::table('results')
                ->where('user_id', $user->id)
                ->selectRaw('COUNT(*) as c, MAX(updated_at) as m')
                ->first();
            $userParts['res'] = ((int) ($resAgg->c ?? 0)).':'.((string) ($resAgg->m ?? ''));
        }

        if ($this->hasTable('course_enrollments')) {
            $enrAgg = DB::table('course_enrollments')
                ->where('user_id', $user->id)
                ->selectRaw('COUNT(*) as c, MAX(updated_at) as m')
                ->first();
            $userParts['enr'] = ((int) ($enrAgg->c ?? 0)).':'.((string) ($enrAgg->m ?? ''));
        }

        if ($user->isParent() && $this->hasTable('family_links')) {
            $childIds = DB::table('family_links')
                ->where('parent_user_id', $user->id)
                ->pluck('student_user_id')
                ->map(static fn ($id) => (int) $id)
                ->all();
            $userParts['kids'] = implode(',', $childIds);

            if ($childIds !== [] && $this->hasTable('results')) {
                $kidRes = DB::table('results')
                    ->whereIn('user_id', $childIds)
                    ->selectRaw('COUNT(*) as c, MAX(updated_at) as m')
                    ->first();
                $userParts['kids_res'] = ((int) ($kidRes->c ?? 0)).':'.((string) ($kidRes->m ?? ''));
            }
        }

        return sha1(json_encode($userParts, JSON_UNESCAPED_UNICODE) ?: '');
    }

    /**
     * Umumiy sayt ma'lumotlari uchun jonli fingerprint.
     */
    public function publicFingerprint(): string
    {
        $parts = [
            'url' => url('/'),
            'locale' => app()->getLocale(),
            'date' => now()->format('Y-m-d-H'),
        ];

        $tables = [
            'posts',
            'categories',
            'teachers',
            'courses',
            'exams',
            'calendar_events',
            'school_classes',
            'site_settings',
            'site_announcements',
            'feature_requests',
            'guides',
            'guide_categories',
        ];

        foreach ($tables as $table) {
            if (! $this->hasTable($table)) {
                $parts[$table] = 'missing';
                continue;
            }

            $hasUpdatedAt = Schema::hasColumn($table, 'updated_at');
            $query = DB::table($table);

            if ($hasUpdatedAt) {
                $row = $query->selectRaw('COUNT(*) as c, MAX(id) as max_id, MAX(updated_at) as max_upd')->first();
                $parts[$table] = sprintf(
                    '%d:%d:%s',
                    (int) ($row->c ?? 0),
                    (int) ($row->max_id ?? 0),
                    (string) ($row->max_upd ?? '')
                );
            } else {
                $row = $query->selectRaw('COUNT(*) as c, MAX(id) as max_id')->first();
                $parts[$table] = sprintf('%d:%d', (int) ($row->c ?? 0), (int) ($row->max_id ?? 0));
            }
        }

        return sha1(json_encode($parts, JSON_UNESCAPED_UNICODE) ?: '');
    }

    /**
     * Saytni xuddi kitobni indekslagandek boblarga bo'lib jonli kontekst yig'ish.
     *
     * @param  array<int, array<string, mixed>>  $history
     */
    public function buildContext(string $query, ?User $user = null, array $history = []): string
    {
        $publicHash = $this->publicFingerprint();

        $baseBookIndex = Cache::remember(
            'ai:live_site_index:v1:'.$publicHash,
            now()->addMinutes(10),
            fn (): string => $this->compileBaseSiteBook()
        );

        $sections = [
            'JORIY SANA VA VAQT: '.now()->timezone(config('app.timezone', 'Asia/Tashkent'))->format('d.m.Y H:i').' (Toshkent vaqti)',
            $baseBookIndex,
        ];

        $deepChapter = $this->compileQueryMatchedDeepContent($query, $history);
        if ($deepChapter !== '') {
            $sections[] = $deepChapter;
        }

        if ($user) {
            $sections[] = $this->compileUserChapter($user);
        }

        return implode("\n\n", array_filter($sections));
    }

    /**
     * Saytning bazaviy barcha boblari (har bir DB o'zgarishida avtomatik yangilanadi).
     */
    private function compileBaseSiteBook(): string
    {
        return implode("\n\n", array_filter([
            $this->compileSchoolPassportChapter(),
            $this->compileSiteNavigationAndRulesChapter(),
            $this->compileLivePostsChapter(),
            $this->compileLiveTeachersChapter(),
            $this->compileLiveCoursesChapter(),
            $this->compileLiveExamsChapter(),
            $this->compileLiveCalendarChapter(),
            $this->compileLiveClassesAndFeaturesChapter(),
            $this->compileLiveGuidesChapter(),
        ]));
    }

    private function compileSchoolPassportChapter(): string
    {
        $about = trans('public.about', [], 'uz');
        $about = is_array($about) ? $about : [];

        $schoolName = $this->setting('school_name', '81-IDUM (Toshkent shahar Uchtepa tumani 81-sonli maktab)');
        $schoolPhone = $this->setting('school_phone', '+99890-958-00-67');
        $schoolAddress = $this->setting('school_address', "Toshkent shahar, Uchtepa tumani, Paxtakor MFY, Ali Qushchi ko'chasi 3-uy");
        $schoolEmail = $this->setting('school_email', '');
        $telegramLink = $this->setting('social_telegram', $this->setting('telegram_url', ''));
        $instagramLink = $this->setting('social_instagram', $this->setting('instagram_url', ''));
        $facebookLink = $this->setting('social_facebook', '');
        $youtubeLink = $this->setting('social_youtube', '');

        $lines = [
            '=== 1-BOB: MAKTAB PASPORTI, RASMIY KO\'RSATKICHLAR VA ALOQA ===',
            "- Maktab nomi: {$schoolName}",
            "- Rasmiy sayt manzili: ".url('/'),
            "- Manzil: {$schoolAddress}",
            "- Telefon: {$schoolPhone}",
        ];

        if ($schoolEmail !== '') {
            $lines[] = "- Email: {$schoolEmail}";
        }
        if ($telegramLink !== '') {
            $lines[] = "- Rasmiy Telegram sahifa: {$telegramLink}";
        }
        if ($instagramLink !== '') {
            $lines[] = "- Rasmiy Instagram sahifa: {$instagramLink}";
        }
        if ($facebookLink !== '') {
            $lines[] = "- Rasmiy Facebook sahifa: {$facebookLink}";
        }
        if ($youtubeLink !== '') {
            $lines[] = "- Rasmiy YouTube sahifa: {$youtubeLink}";
        }

        foreach (['passport_facts', 'education_process_facts', 'staffing_facts', 'results_facts'] as $factGroup) {
            $items = $about[$factGroup] ?? [];
            if (! is_array($items)) {
                continue;
            }
            foreach ($items as $fact) {
                $label = trim((string) ($fact['label'] ?? ''));
                $value = trim((string) ($fact['value'] ?? ''));
                if ($label !== '' && $value !== '') {
                    $lines[] = "- {$label}: {$value}";
                }
            }
        }

        $facilities = $about['facilities'] ?? [];
        if (is_array($facilities) && $facilities !== []) {
            $facilitySummary = [];
            foreach ($facilities as $group) {
                $groupTitle = trim((string) ($group['title'] ?? ''));
                $groupItems = is_array($group['items'] ?? null) ? implode(', ', $group['items']) : '';
                if ($groupTitle !== '' && $groupItems !== '') {
                    $facilitySummary[] = "{$groupTitle}: {$groupItems}";
                }
            }
            if ($facilitySummary !== []) {
                $lines[] = '- Moddiy-texnik baza: '.implode(' | ', $facilitySummary);
            }
        }

        $domesticItems = $about['facility_domestic']['items'] ?? [];
        if (is_array($domesticItems) && $domesticItems !== []) {
            $lines[] = '- Maishiy sharoitlar: '.implode(', ', $domesticItems);
        }

        $members = collect($about['site_credits_members'] ?? [])
            ->map(static fn ($m) => trim((string) ($m['name'] ?? '')).' ('.trim((string) ($m['date'] ?? '')).')')
            ->filter()
            ->all();
        $contributors = collect($about['site_credits_contributors'] ?? [])
            ->map(static fn ($c) => trim((string) ($c['name'] ?? '')).' — '.trim((string) ($c['meta'] ?? '')))
            ->filter()
            ->all();

        if ($members !== []) {
            $lines[] = '- Veb-sayt mualliflari (dasturchi o\'quvchilar): '.implode(', ', $members);
        }
        if ($contributors !== []) {
            $lines[] = '- Saytga maslahat va ko\'mak berganlar: '.implode(', ', $contributors);
        }

        if ($this->hasTable('site_announcements')) {
            $announcement = SiteAnnouncement::getActive();
            if ($announcement && trim((string) $announcement->message) !== '') {
                $annLine = '- SAYTDAGI JORIY MUHIM E\'LON: '.$this->cleanText($announcement->message, 300);
                if (filled($announcement->link_url)) {
                    $annLine .= ' (Havola: '.$announcement->link_url.')';
                }
                $lines[] = $annLine;
            }
        }

        return implode("\n", $lines);
    }

    private function compileSiteNavigationAndRulesChapter(): string
    {
        $supporterPrice = number_format((int) $this->setting('donation_supporter_price', '15000'), 0, '.', ' ');
        $premiumPrice = number_format((int) $this->setting('donation_premium_price', '35000'), 0, '.', ' ');
        $vipPrice = number_format((int) $this->setting('donation_vip_price', '75000'), 0, '.', ' ');
        $ranks = \App\Models\Donation::RANK_CONFIG();
        $perks = fn (string $rank) => "kuniga {$ranks[$rank]['ai_chat_limit']} ta AI so'rov, {$ranks[$rank]['priority']} ta donor mavzusi, ota-onaga ".($ranks[$rank]['priority'] + 2)." ta farzand, o'qituvchiga {$ranks[$rank]['course_limit']} ta kurs, blok muddati {$ranks[$rank]['ban_reduction_percent']}% qisqaroq";

        $lines = [
            '=== 2-BOB: SAYT XARITASI (BO\'LIMLAR VA ISHLASH QOIDALARI) ===',
            '- Bosh sahifa: '.$this->safeRoute('home', '/'),
            '- Maktab haqida (rasmiy pasport va ko\'rsatkichlar): '.$this->safeRoute('about', '/about'),
            '- Yangiliklar (postlar, video yangiliklar, izoh va layklar): '.$this->safeRoute('post', '/post'),
            '- Ustozlar (o\'qituvchilar katalogi, fani va toifasi bo\'yicha qidiruv): '.$this->safeRoute('teacher', '/teacher'),
            '- Kurslar (qo\'shimcha to\'garaklar va o\'quv kurslariga onlayn yozilish): '.$this->safeRoute('courses', '/courses'),
            '- Imtihonlar (onlayn test va nazorat imtihonlari — tizimga kirgan o\'quvchilar uchun): '.$this->safeRoute('exam.index', '/exams'),
            '- Maktab taqvimi (tadbirlar, bayramlar va muhim sanalar): '.$this->safeRoute('calendar', '/taqvim'),
            '- Takliflar doskasi (saytni rivojlantirish uchun g\'oya qoldirish va ovoz berish): '.$this->safeRoute('feature-requests.index', '/feature-requests'),
            '- Video qo\'llanmalar (saytdan foydalanishni videoda o\'rgatuvchi darslar, qadamma-qadam izoh bilan): '.$this->safeRoute('guides.index', '/qollanmalar'),
            '- Aloqa (maktab ma\'muriyatiga rasmiy xabar yuborish): '.$this->safeRoute('contact', '/contact'),
            '- Shaxsiy profil va sozlamalar: '.$this->safeRoute('profile.show', '/profile'),
            '- Mening imtihon natijalarim: '.$this->safeRoute('profile.results.index', '/profile/natijalar'),
            '- Saqlanganlar (xatcho\'plar): '.$this->safeRoute('profile.bookmarks.index', '/profile/bookmarks'),
            '- Loyihani qo\'llab-quvvatlash (Donorlik imtiyozlari): '.$this->safeRoute('donation.index', '/donation').' va temalar ko\'rgazmasi: '.$this->safeRoute('donation.themes', '/donation/temalar'),
            '- Donat qilish: tarifni tanlash, saytdagi karta rekvizitlariga to‘lov qilish va rasm/PDF chekni yuklash. Aktivatsiya kodi yoki Telegramga yozish talab qilinmaydi. Chek yuborilganda Gemini AI avtomatik tahlil qiladi; foydalanuvchi AI tekshiruvini o‘chira olmaydi. Tahlil tugagach admin bank tushumini tekshiradi va qaror beradi. AI donor huquqini o‘zi bermaydi. Arizalar: '.$this->safeRoute('donation.requests.index', '/donation/requests'),
            '- Tizimga kirish va ro\'yxatdan o\'tish: email/telefon va parol yoki Google orqali amalga oshiriladi, Telegram bot (@maktab81_verify_bot) orqali telefon tasdiqlanadi va parolni tiklash mumkin.',
            '- Ota-ona va farzand bog\'lash: O\'quvchi o\'z profilidan 6 xonali maxsus oilaviy kod oladi, ota-ona esa o\'z profilidan shu kodni kiritib farzandini bog\'laydi (natijalar va bildirishnomalarni kuzatib boradi).',
            "- Donorlik darajalari (oylik narx): Supporter ({$supporterPrice} so'm — {$perks('supporter')}), Premium ({$premiumPrice} so'm — {$perks('premium')}), VIP ({$vipPrice} so'm — {$perks('vip')}). Har bir donorga: donor nishoni va rangli ism, profil ko'rinishini sozlash, chatda qo'shimcha stikerlar, natijalarni CSV yuklab olish, avatar 10 MB gacha. 3 oy va 1 yillik to'lovda chegirma bo'lishi mumkin. Oddiy foydalanuvchilar uchun kunlik AI limiti 30 ta so'rov.",
            '- Rasmiy murojaat (texnik muammo): Foydalanuvchi chatda "Muammo bor" deb yozsa yoki Aloqa sahifasidan yuborsa, maktab adminlariga rasmiy murojaat tushadi.',
        ];

        return implode("\n", $lines);
    }

    private function compileLivePostsChapter(): string
    {
        if (! $this->hasTable('posts')) {
            return "=== 3-BOB: YANGILIKLAR ===\n- Yangiliklar jadvali mavjud emas.";
        }

        $totalPosts = Post::query()->count();
        $categories = $this->hasTable('categories')
            ? Category::query()->withCount('posts')->orderBy('name')->get()
            : collect();

        $lines = [
            '=== 3-BOB: SAYT YANGILIKLARI (JONLI BAZA) ===',
            "- Saytdagi jami yangiliklar soni: {$totalPosts} ta (Barcha yangiliklar sahifasi: ".$this->safeRoute('post', '/post').')',
        ];

        if ($categories->isNotEmpty()) {
            $catList = $categories
                ->map(static fn (Category $cat) => "{$cat->name} ({$cat->posts_count} ta)")
                ->implode(', ');
            $lines[] = "- Yangilik kategoriyalari: {$catList}";
        }

        if ($totalPosts === 0) {
            $lines[] = "- Hozircha saytga birorta ham yangilik joylanmagan (bazada 0 ta yangilik bor). Yangi post qo'shilishi bilan shu yerda avtomatik ko'rinadi.";

            return implode("\n", $lines);
        }

        $latestPosts = Post::query()
            ->with('category')
            ->withCount(['comments', 'likes'])
            ->latest('created_at')
            ->latest('id')
            ->limit(15)
            ->get();

        $lines[] = '- Eng so\'nggi yangiliklar ro\'yxati (yangidan eskiga qarab):';

        foreach ($latestPosts as $index => $post) {
            $num = $index + 1;
            $date = $post->created_at ? $post->created_at->timezone(config('app.timezone', 'Asia/Tashkent'))->format('d.m.Y H:i') : '-';
            $categoryName = $post->category?->name ?: 'Umumiy';
            $postUrl = $this->safeRoute('post.show', '/post/'.$post->slug, ['post' => $post->slug]);
            $videoBadge = $post->hasVideo() ? ' [Videoli]' : '';
            $combinedSource = trim(
                strip_tags((string) $post->short_content).' '.strip_tags((string) $post->content)
            );
            $summaryLimit = $index < 5 ? 800 : 320;
            $summary = $this->cleanText($combinedSource, $summaryLimit);

            $lines[] = sprintf(
                "  %d) \"%s\"%s | Kategoriya: %s | Sana: %s | Ko'rishlar: %d, Layk: %d, Izoh: %d | Havola: %s\n     Mazmuni: %s",
                $num,
                $this->cleanText($post->title, 160),
                $videoBadge,
                $this->cleanText($categoryName, 60),
                $date,
                (int) ($post->views ?? 0),
                (int) ($post->likes_count ?? 0),
                (int) ($post->comments_count ?? 0),
                $postUrl,
                $summary !== '' ? $summary : 'Matn kiritilmagan'
            );
        }

        return implode("\n", $lines);
    }

    private function compileLiveTeachersChapter(): string
    {
        if (! $this->hasTable('teachers')) {
            return "=== 4-BOB: USTOZLAR ===\n- Ustozlar jadvali mavjud emas.";
        }

        $teachers = Teacher::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('full_name')
            ->get();

        $lines = [
            '=== 4-BOB: MAKTAB USTOZLARI KATALOGI (JONLI BAZA) ===',
            '- Faol ustozlar: '.$teachers->count().' nafar (Ustozlar sahifasi: '.$this->safeRoute('teacher', '/teacher').')',
        ];

        if ($teachers->isEmpty()) {
            $lines[] = '- Hozircha ustozlar ro\'yxati bo\'sh.';

            return implode("\n", $lines);
        }

        // Fanlar bo'yicha ixcham guruhlash (barcha ustozlar to'liq ismlari bilan kiradi, token tejaydi)
        $grouped = $teachers->groupBy(function (Teacher $t): string {
            $subject = trim((string) $t->subject);

            return $subject !== '' ? $this->cleanText($subject, 50) : 'Boshqa fanlar';
        });

        foreach ($grouped as $subject => $subjectTeachers) {
            $entries = $subjectTeachers->map(function (Teacher $teacher): string {
                $meta = [];
                if (filled($teacher->lavozim) && mb_strtolower(trim((string) $teacher->lavozim), 'UTF-8') !== "o'qituvchi") {
                    $meta[] = $this->cleanText($teacher->lavozim, 35);
                }
                if (filled($teacher->toifa)) {
                    $meta[] = $this->cleanText($teacher->toifa, 25);
                }
                if ((int) ($teacher->experience_years ?? 0) > 0) {
                    $meta[] = ((int) $teacher->experience_years).'y';
                }

                $name = $this->cleanText($teacher->full_name, 70);

                return $meta !== [] ? "{$name} (".implode(', ', $meta).')' : $name;
            })->implode('; ');

            $lines[] = "  - {$subject} ({$subjectTeachers->count()}): {$entries}";
        }

        return implode("\n", $lines);
    }

    private function compileLiveCoursesChapter(): string
    {
        if (! $this->hasTable('courses')) {
            return "=== 5-BOB: KURSLAR ===\n- Kurslar jadvali mavjud emas.";
        }

        $courses = Course::query()
            ->with(['teacher', 'creator'])
            ->withCount([
                'enrollments as approved_enrollments_count' => static fn ($q) => $q->where('status', CourseEnrollment::STATUS_APPROVED),
            ])
            ->where('status', Course::STATUS_PUBLISHED)
            ->latest('created_at')
            ->get();

        $lines = [
            '=== 5-BOB: O\'QUV KURSLARI VA TO\'GARAKLAR (JONLI BAZA) ===',
            '- Faol (e\'lon qilingan) kurslar soni: '.$courses->count().' ta (Kurslar sahifasi: '.$this->safeRoute('courses', '/courses').')',
        ];

        if ($courses->isEmpty()) {
            $lines[] = '- Hozircha saytda e\'lon qilingan faol kurslar yo\'q.';

            return implode("\n", $lines);
        }

        foreach ($courses as $course) {
            $url = $this->safeRoute('courses.show', '/courses/'.$course->id, ['course' => $course->id]);
            $instructor = $course->instructorName();
            $subject = $course->instructorSubject();
            $price = filled($course->price) ? $this->cleanText($course->price, 60) : 'Kelishilgan / bepul';
            $duration = filled($course->duration) ? $this->cleanText($course->duration, 60) : 'Kiritilmagan';
            $startDate = $course->start_date ? $course->start_date->format('d.m.Y') : 'Ochiq qabul';
            $capacity = $course->max_enrollments
                ? sprintf('%d/%d band', (int) ($course->approved_enrollments_count ?? 0), (int) $course->max_enrollments)
                : 'Cheklanmagan';
            $desc = $this->cleanText((string) $course->description, 260);

            $lines[] = sprintf(
                "  - Kurs: \"%s\" | Ustoz: %s (%s) | Narx: %s | Davomiyligi: %s | Boshlanishi: %s | Joylar: %s | Havola: %s%s",
                $this->cleanText($course->title, 120),
                $this->cleanText($instructor, 80),
                $this->cleanText($subject, 60),
                $price,
                $duration,
                $startDate,
                $capacity,
                $url,
                $desc !== '' ? "\n    Tavsif: {$desc}" : ''
            );
        }

        return implode("\n", $lines);
    }

    private function compileLiveExamsChapter(): string
    {
        if (! $this->hasTable('exams')) {
            return "=== 6-BOB: IMTIHONLAR ===\n- Imtihonlar jadvali mavjud emas.";
        }

        $exams = Exam::query()
            ->where('is_active', true)
            ->withCount('questions')
            ->latest('created_at')
            ->get();

        $lines = [
            '=== 6-BOB: ONLAYN IMTIHONLAR (JONLI BAZA) ===',
            '- Faol imtihonlar soni: '.$exams->count().' ta (Imtihonlar sahifasi: '.$this->safeRoute('exam.index', '/exams').')',
        ];

        if ($exams->isEmpty()) {
            $lines[] = '- Hozircha ochiq faol imtihonlar yo\'q.';

            return implode("\n", $lines);
        }

        foreach ($exams as $exam) {
            $url = $this->safeRoute('exam.start.page', '/exams/'.$exam->id, ['exam' => $exam->id]);
            $gradesLabel = $exam->allowedGradesLabel();
            $openTime = $exam->availableFromLabel() ?: 'Hozir ochiq';
            $questionsCount = (int) ($exam->required_questions ?: $exam->questions_count);

            $lines[] = sprintf(
                '  - Imtihon: "%s" | Sinflar: %s | Vaqt: %d daqiqa | Savollar: %d ta | Maks ball: %d (O\'tish balli: %d) | Ochilish vaqti: %s | Havola: %s',
                $this->cleanText($exam->title, 120),
                $this->cleanText($gradesLabel, 120),
                (int) ($exam->duration_minutes ?? 0),
                $questionsCount,
                (int) ($exam->total_points ?? 0),
                (int) ($exam->passing_points ?? 0),
                $openTime,
                $url
            );
        }

        return implode("\n", $lines);
    }

    private function compileLiveCalendarChapter(): string
    {
        if (! $this->hasTable('calendar_events')) {
            return "=== 7-BOB: MAKTAB TAQVIMI ===\n- Taqvim jadvali mavjud emas.";
        }

        $totalEvents = CalendarEvent::query()->count();
        $calendarUrl = $this->safeRoute('calendar', '/taqvim');

        $lines = [
            '=== 7-BOB: MAKTAB TAQVIMI VA TADBIRLAR (JONLI BAZA) ===',
            "- Jami taqvim yozuvlari: {$totalEvents} ta (Taqvim sahifasi: {$calendarUrl})",
        ];

        if ($totalEvents === 0) {
            $lines[] = '- Hozircha taqvimga tadbirlar kiritilmagan.';

            return implode("\n", $lines);
        }

        $today = now()->toDateString();

        $upcoming = CalendarEvent::query()
            ->whereDate('event_date', '>=', $today)
            ->orderBy('event_date')
            ->orderBy('sort_order')
            ->limit(15)
            ->get();

        $recent = CalendarEvent::query()
            ->whereDate('event_date', '<', $today)
            ->orderByDesc('event_date')
            ->limit(8)
            ->get();

        if ($upcoming->isNotEmpty()) {
            $lines[] = '- Yaqinlashayotgan tadbirlar:';
            foreach ($upcoming as $event) {
                $lines[] = $this->formatCalendarEventLine($event);
            }
        }

        if ($recent->isNotEmpty()) {
            $lines[] = '- Yaqinda bo\'lib o\'tgan tadbirlar:';
            foreach ($recent as $event) {
                $lines[] = $this->formatCalendarEventLine($event);
            }
        }

        return implode("\n", $lines);
    }

    private function formatCalendarEventLine(CalendarEvent $event): string
    {
        $date = $event->event_date ? $event->event_date->format('d.m.Y') : '-';
        $time = filled($event->time_note) ? ' ('.$this->cleanText($event->time_note, 60).')' : '';
        $body = $this->cleanText((string) $event->body, 220);

        return sprintf(
            '  - %s%s: "%s"%s',
            $date,
            $time,
            $this->cleanText($event->title, 120),
            $body !== '' ? " — {$body}" : ''
        );
    }

    private function compileLiveClassesAndFeaturesChapter(): string
    {
        $lines = [
            '=== 8-BOB: MAKTAB SINFLARI VA FOYDALANUVCHI TAKLIFLARI ===',
        ];

        if ($this->hasTable('school_classes')) {
            $classes = SchoolClass::query()
                ->active()
                ->orderBy('grade_number')
                ->orderBy('sort_order')
                ->orderBy('section')
                ->get();

            if ($classes->isNotEmpty()) {
                $grouped = $classes->groupBy('grade_number')
                    ->map(static fn (Collection $group, $gradeNum) => $gradeNum.'-sinf: '.$group->map(static fn (SchoolClass $c) => $c->display_name)->implode(', '))
                    ->values()
                    ->implode(' | ');

                $lines[] = '- Saytdagi jami faol sinflar ('.$classes->count().' ta): '.$grouped;
            }
        }

        if ($this->hasTable('feature_requests')) {
            $features = FeatureRequest::query()
                ->where('is_active', true)
                ->withCount('votes')
                ->orderByDesc('votes_count')
                ->latest('created_at')
                ->limit(10)
                ->get();

            $lines[] = '- Foydalanuvchi takliflari (Takliflar sahifasi: '.$this->safeRoute('feature-requests.index', '/feature-requests').'): '.$features->count().' ta ko\'rsatilmoqda.';
            foreach ($features as $feature) {
                $lines[] = sprintf(
                    '  - "%s" [Holati: %s, Ovozlar: %d] — %s',
                    $this->cleanText($feature->title, 100),
                    (string) $feature->status,
                    (int) ($feature->votes_count ?? 0),
                    $this->cleanText((string) $feature->description, 150)
                );
            }
        }

        return implode("\n", $lines);
    }

    /**
     * Video qo'llanmalar — AI yordamchi "qanday qilaman?" savollariga mos qo'llanma havolasini berishi uchun.
     */
    private function compileLiveGuidesChapter(): string
    {
        if (! $this->hasTable('guides')) {
            return '';
        }

        $guides = Guide::publishedInOrder();
        if ($guides->isEmpty()) {
            return '';
        }

        $lines = [
            '=== 9-BOB: VIDEO QO\'LLANMALAR (SAYTDAN FOYDALANISH BO\'YICHA) ===',
            '- Foydalanuvchi saytda biror ishni qanday qilishni so\'rasa, mos qo\'llanma havolasini bering va qadamlarni qisqacha tushuntiring. Ro\'yxat: '.$this->safeRoute('guides.index', '/qollanmalar'),
        ];

        foreach ($guides->take(60) as $guide) {
            $audiences = $guide->isForEveryone() ? 'hamma' : implode(', ', $guide->audienceList());
            $lines[] = sprintf(
                '- "%s" [Bo\'lim: %s, Kim uchun: %s] — %s Havola: %s',
                $this->cleanText($guide->title, 140),
                $this->cleanText($guide->category?->name ?: 'Umumiy', 60),
                $audiences,
                $this->cleanText($guide->summary, 220),
                $this->safeRoute('guides.show', '/qollanmalar/'.$guide->slug, ['guide' => $guide->slug])
            );
        }

        return implode("\n", $lines);
    }

    /**
     * Savoldagi kalit so'zlar asosida bazadan chuqur qidiruv (masalan, eski yangiliklarning
     * to'liq matni yoki aniq bitta ustozning to'liq tarjimai holi va yutuqlari).
     *
     * @param  array<int, array<string, mixed>>  $history
     */
    private function compileQueryMatchedDeepContent(string $query, array $history = []): string
    {
        $recentUserContext = collect($history)
            ->where('role', 'user')
            ->take(-2)
            ->pluck('text')
            ->implode(' ');

        $keywords = $this->extractSearchKeywords($query.' '.$recentUserContext);
        if ($keywords === []) {
            return '';
        }

        $deepLines = [];

        if ($this->hasTable('posts')) {
            $matchedPosts = Post::query()
                ->with('category')
                ->withCount(['comments', 'likes'])
                ->where(function ($builder) use ($keywords): void {
                    foreach ($keywords as $kw) {
                        $like = '%'.addcslashes($kw, '%_\\').'%';
                        $builder->orWhere('title', 'like', $like)
                            ->orWhere('title_en', 'like', $like)
                            ->orWhere('short_content', 'like', $like)
                            ->orWhere('content', 'like', $like);
                    }
                })
                ->latest('created_at')
                ->limit(5)
                ->get();

            foreach ($matchedPosts as $post) {
                $postUrl = $this->safeRoute('post.show', '/post/'.$post->slug, ['post' => $post->slug]);
                $date = $post->created_at ? $post->created_at->timezone(config('app.timezone', 'Asia/Tashkent'))->format('d.m.Y H:i') : '-';
                $fullBody = $this->cleanText(trim($post->short_content."\n".$post->content), 1400);
                $deepLines[] = sprintf(
                    "- [TOPILGAN YANGILIK TO'LIQ MATNI] \"%s\" (Sana: %s, Kategoriya: %s, Havola: %s):\n  %s",
                    $this->cleanText($post->title, 160),
                    $date,
                    $this->cleanText($post->category?->name ?: 'Umumiy', 60),
                    $postUrl,
                    $fullBody
                );
            }
        }

        if ($this->hasTable('teachers')) {
            $matchedTeachers = Teacher::query()
                ->where('is_active', true)
                ->where(function ($builder) use ($keywords): void {
                    foreach ($keywords as $kw) {
                        $like = '%'.addcslashes($kw, '%_\\').'%';
                        $builder->orWhere('full_name', 'like', $like)
                            ->orWhere('subject', 'like', $like)
                            ->orWhere('lavozim', 'like', $like)
                            ->orWhere('bio', 'like', $like)
                            ->orWhere('achievements', 'like', $like);
                    }
                })
                ->limit(5)
                ->get();

            foreach ($matchedTeachers as $teacher) {
                $bio = $this->cleanText((string) $teacher->bio, 450);
                $achievements = $this->cleanText((string) $teacher->achievements, 450);
                $url = $this->safeRoute('teacher.show', '/teacher/'.$teacher->slug, ['teacher' => $teacher->slug]);

                $deepLines[] = sprintf(
                    "- [USTOZ PROFILI] %s | Fan: %s | Lavozim: %s | Toifa: %s | Staj: %d yil | Sinflar: %s | Havola: %s%s%s",
                    $this->cleanText($teacher->full_name, 100),
                    $this->cleanText((string) ($teacher->subject ?: '-'), 60),
                    $this->cleanText((string) ($teacher->lavozim ?: '-'), 60),
                    $this->cleanText((string) ($teacher->toifa ?: '-'), 40),
                    (int) ($teacher->experience_years ?? 0),
                    $this->cleanText((string) ($teacher->grades ?: '-'), 40),
                    $url,
                    $bio !== '' ? "\n  Bio: {$bio}" : '',
                    $achievements !== '' ? "\n  Yutuqlari: {$achievements}" : ''
                );
            }
        }

        if ($this->hasTable('guides')) {
            $matchedGuides = Guide::query()
                ->published()
                ->with('category')
                ->where(function ($builder) use ($keywords): void {
                    foreach ($keywords as $kw) {
                        $like = '%'.addcslashes($kw, '%_\\').'%';
                        $builder->orWhere('title', 'like', $like)
                            ->orWhere('summary', 'like', $like)
                            ->orWhere('body', 'like', $like);
                    }
                })
                ->orderBy('sort_order')
                ->limit(3)
                ->get();

            foreach ($matchedGuides as $guide) {
                $deepLines[] = sprintf(
                    "- [VIDEO QO'LLANMA] \"%s\" (Bo'lim: %s, Havola: %s):\n  %s",
                    $this->cleanText($guide->title, 160),
                    $this->cleanText($guide->category?->name ?: 'Umumiy', 60),
                    $this->safeRoute('guides.show', '/qollanmalar/'.$guide->slug, ['guide' => $guide->slug]),
                    $this->cleanText(trim($guide->summary."\n".$guide->body), 1200)
                );
            }
        }

        if ($deepLines === []) {
            return '';
        }

        return "=== MAXSUS TOPILMA: SAVOLGA MOS SAHIFALARNING TO'LIQ TAFSILOTLARI ===\n".implode("\n", $deepLines);
    }

    private function compileUserChapter(User $user): string
    {
        $displayName = trim((string) ($user->name ?: $user->buildNameFromParts()));
        $donorStatus = $user->isDonor()
            ? ($user->donorRankLabel() ?: (string) $user->donation_rank)
            : 'Oddiy foydalanuvchi';

        $lines = [
            '=== JORIY FOYDALANUVCHI SHAXSIY KABINETI (FAQAT SHU FOYDALANUVCHI UCHUN) ===',
            '- Ism: '.($displayName !== '' ? $displayName : 'Foydalanuvchi'),
            '- Rol: '.$user->localizedRoleLabel(),
            '- Sinf / maqom: '.$user->displayGrade(),
            '- Donorlik darajasi: '.$donorStatus,
            '- Telegram bog\'langanmi: '.($user->telegram_chat_id ? 'Ha' : 'Yo\'q'),
        ];

        if ($this->hasTable('course_enrollments') && $this->hasTable('courses')) {
            $enrollments = CourseEnrollment::query()
                ->with('course')
                ->where('user_id', $user->id)
                ->latest('created_at')
                ->limit(10)
                ->get();

            if ($enrollments->isNotEmpty()) {
                $items = $enrollments->map(function (CourseEnrollment $enr): string {
                    $title = $enr->course ? $this->cleanText($enr->course->title, 80) : 'O\'chirilgan kurs';
                    $statusLabel = match ($enr->status) {
                        CourseEnrollment::STATUS_APPROVED => 'Tasdiqlangan',
                        CourseEnrollment::STATUS_REJECTED => 'Rad etilgan',
                        default => 'Ko\'rib chiqilmoqda',
                    };

                    return "\"{$title}\" ({$statusLabel})";
                })->implode(', ');

                $lines[] = '- Yozilgan kurslari: '.$items;
            } else {
                $lines[] = '- Yozilgan kurslari: Hozircha hech qaysi kursga ariza topshirmagan.';
            }
        }

        if ($this->hasTable('results') && $this->hasTable('exams')) {
            $results = Result::query()
                ->with('exam')
                ->where('user_id', $user->id)
                ->whereNotNull('submitted_at')
                ->latest('submitted_at')
                ->limit(8)
                ->get();

            if ($results->isNotEmpty()) {
                $lines[] = '- Topshirgan oxirgi imtihon natijalari:';
                foreach ($results as $res) {
                    $examTitle = $res->exam ? $this->cleanText($res->exam->title, 90) : 'Imtihon';
                    $date = $res->submitted_at ? $res->submitted_at->format('d.m.Y H:i') : '-';
                    $passText = $res->passed ? 'O\'tdi' : 'O\'tmadi';
                    $lines[] = sprintf(
                        '  - "%s": %d / %d ball (%s, %s)',
                        $examTitle,
                        (int) ($res->points_earned ?? $res->score ?? 0),
                        (int) ($res->points_max ?? 0),
                        $passText,
                        $date
                    );
                }
            } else {
                $lines[] = '- Imtihon natijalari: Hozircha yakunlangan imtihon natijalari yo\'q.';
            }
        }

        if ($user->isParent() && $this->hasTable('family_links')) {
            $children = $user->linkedStudents()->get();
            if ($children->isNotEmpty()) {
                $lines[] = '- Ulangan farzandlari:';
                foreach ($children as $child) {
                    $childLine = sprintf(
                        '  - %s (Sinf: %s)',
                        $this->cleanText((string) $child->name, 80),
                        $child->displayGrade()
                    );

                    if ($this->hasTable('results')) {
                        $childResults = Result::query()
                            ->with('exam')
                            ->where('user_id', $child->id)
                            ->whereNotNull('submitted_at')
                            ->latest('submitted_at')
                            ->limit(3)
                            ->get();

                        if ($childResults->isNotEmpty()) {
                            $resSummary = $childResults->map(static fn (Result $r) => sprintf(
                                '%s: %d/%d ball',
                                $r->exam?->title ?? 'Imtihon',
                                (int) ($r->points_earned ?? $r->score ?? 0),
                                (int) ($r->points_max ?? 0)
                            ))->implode('; ');
                            $childLine .= ' | Oxirgi natijalari: '.$resSummary;
                        }
                    }

                    $lines[] = $childLine;
                }
            } else {
                $lines[] = '- Ulangan farzandlari: Hozircha farzand akkaunti bog\'lanmagan (Profil sahifasida 6 xonali oilaviy kod orqali ulanadi).';
            }
        }

        return implode("\n", $lines);
    }

    /**
     * @return array<int, string>
     */
    private function extractSearchKeywords(string $text): array
    {
        $normalized = mb_strtolower($text, 'UTF-8');
        $normalized = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $normalized) ?? '';
        $parts = preg_split('/\s+/u', trim($normalized)) ?: [];

        $stopWords = [
            'salom', 'assalomu', 'alaykum', 'menga', 'manga', 'uchun', 'bilan', 'haqida',
            'qanday', 'qanaqa', 'qaysi', 'qachon', 'qayerda', 'qayerdan', 'nechta', 'necha',
            'kim', 'kimlar', 'nima', 'nimalar', 'nega', 'nimaga', 'saytda', 'sayt', 'maktab',
            'maktabda', 'maktabning', 'bor', 'bormi', 'yoq', 'yoqmi', 'bering', 'aytib',
            'ayting', 'ko\'rsat', 'korsat', 'yordam', 'kerak', 'iltimos', 'rahmat', 'ham',
            'shu', 'ushbu', 'mana', 'barcha', 'hamma', 'eng', 'oxirgi', 'yangi', 'yangilik',
            'yangiliklar', 'ustoz', 'ustozlar', 'kurs', 'kurslar', 'imtihon', 'imtihonlar',
            'what', 'where', 'when', 'which', 'about', 'please', 'tell', 'show', 'school',
            'как', 'какой', 'какие', 'когда', 'где', 'про', 'школе', 'школа', 'сайт', 'есть',
        ];

        $keywords = [];
        foreach ($parts as $word) {
            if (mb_strlen($word, 'UTF-8') < 3) {
                continue;
            }
            if (in_array($word, $stopWords, true)) {
                continue;
            }
            $keywords[$word] = $word;
            if (count($keywords) >= 7) {
                break;
            }
        }

        return array_values($keywords);
    }

    private function setting(string $key, string $default = ''): string
    {
        if (! $this->hasTable('site_settings')) {
            return $default;
        }

        try {
            $value = SiteSetting::get($key, $default);

            return trim((string) ($value ?? $default));
        } catch (\Throwable) {
            return $default;
        }
    }

    private function safeRoute(string $name, string $fallbackPath, array $parameters = []): string
    {
        try {
            if (Route::has($name)) {
                return route($name, $parameters);
            }
        } catch (\Throwable) {
            // Isolated test fallback
        }

        return url($fallbackPath);
    }

    private function cleanText(?string $value, int $limit = 300): string
    {
        $plain = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = preg_replace('/\s+/u', ' ', trim($plain)) ?? '';

        return Str::limit($plain, $limit, '...');
    }

    private function hasTable(string $table): bool
    {
        if (! array_key_exists($table, $this->tableExists)) {
            try {
                $this->tableExists[$table] = Schema::hasTable($table);
            } catch (\Throwable) {
                $this->tableExists[$table] = false;
            }
        }

        return $this->tableExists[$table];
    }
}
