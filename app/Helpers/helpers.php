<?php

if (! function_exists('seo_absolute_url')) {
    /**
     * Qidiruv tizimlari va ijtimoiy tarmoqlar uchun to'liq URL: "/storage/a.jpg" -> "https://example.com/storage/a.jpg".
     * app_public_asset()/app_storage_asset() ko'pincha nisbiy yo'l qaytaradi, og:image va JSON-LD esa absolyut bo'lishi shart.
     */
    function seo_absolute_url(?string $path): string
    {
        $path = trim((string) $path);

        if ($path === '' || preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return url(ltrim($path, '/'));
    }
}

if (! function_exists('school_email')) {
    /**
     * Saytdagi aloqa email'i: admin sozlamasi (school_email) ustun, bo'sh bo'lsa config('app.school_email').
     */
    function school_email(): string
    {
        $fromSettings = '';

        try {
            $fromSettings = trim((string) \App\Models\SiteSetting::get('school_email'));
        } catch (\Throwable) {
            // Jadval hali yo'q (migratsiyadan oldin) — standart qiymat ishlatiladi.
        }

        $email = $fromSettings !== '' ? $fromSettings : trim((string) config('app.school_email'));

        return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '';
    }
}

if (! function_exists('gmail_compose_url')) {
    function gmail_compose_url(string $email, ?string $subject = null, ?string $body = null): string
    {
        $query = array_filter([
            'view' => 'cm',
            'fs' => '1',
            'to' => trim($email),
            'su' => $subject,
            'body' => $body,
        ], static fn ($value) => $value !== null && $value !== '');

        return 'https://mail.google.com/mail/?'.http_build_query($query, '', '&', PHP_QUERY_RFC3986);
    }
}

if (! function_exists('app_public_base_url')) {
    function app_public_base_url(): string
    {
        if (app()->runningInConsole()) {
            return '';
        }

        $baseUrl = request()->getBaseUrl();

        if (str_ends_with($baseUrl, '/index.php')) {
            $baseUrl = substr($baseUrl, 0, -strlen('/index.php'));
        }

        if ($baseUrl === '') {
            $appPath = parse_url((string) config('app.url'), PHP_URL_PATH) ?: '';
            $baseUrl = rtrim($appPath, '/');
        }

        return rtrim($baseUrl, '/');
    }
}

if (! function_exists('app_public_asset')) {
    function app_public_asset(string $path): string
    {
        $path = '/'.ltrim($path, '/');

        if (app()->runningInConsole()) {
            return $path;
        }

        $baseUrl = app_public_base_url();

        return ($baseUrl !== '' ? $baseUrl : '').$path;
    }
}

if (! function_exists('app_asset_version')) {
    /**
     * Static asset cache-busting versiyasi.
     * Production: APP_ASSET_VERSION va fayl mtime. Local: fayl mtime (request ichida bir marta).
     */
    function app_asset_version(string $path): string
    {
        static $versions = [];

        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');
        $configuredVersion = trim((string) config('app.asset_version', ''));
        $cacheKey = $normalizedPath.'|'.app()->environment().'|'.$configuredVersion;

        if (isset($versions[$cacheKey])) {
            return $versions[$cacheKey];
        }

        $fullPath = public_path($normalizedPath);

        if (is_file($fullPath)) {
            $mtime = (string) filemtime($fullPath);

            return $versions[$cacheKey] = ($configuredVersion !== '' && ! app()->environment('local'))
                ? $configuredVersion.'-'.$mtime
                : $mtime;
        }

        return $versions[$cacheKey] = $configuredVersion !== '' ? $configuredVersion : '1';
    }
}

if (! function_exists('app_storage_asset')) {
    /**
     * Public diskdagi fayl uchun to‘liq URL (admin va sayt bir xil ishlashi uchun).
     * Eski yozuvlarda "storage/..." takrori yoki to‘liq http URL bo‘lishi mumkin — normalize qilinadi.
     */
    function app_storage_asset(?string $path): ?string
    {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = str_replace('\\', '/', $path);
        $path = ltrim($path, '/');

        while (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        if ($path === '') {
            return null;
        }

        // media-db diskida fayllar bazada — /media/{path} route orqali beriladi.
        if (config('filesystems.disks.public.driver') === 'media-db') {
            $encodedPath = implode('/', array_map('rawurlencode', explode('/', $path)));

            $baseUrl = app_public_base_url();

            return ($baseUrl === '' ? '' : $baseUrl).'/media/'.$encodedPath;
        }

        // Always build absolute URL using app_public_base_url()
        $baseUrl = app_public_base_url();
        if ($baseUrl === '') {
            return '/storage/'.$path;
        }

        return $baseUrl.'/storage/'.$path;
    }
}

if (! function_exists('cache_key_home_posts')) {
    function cache_key_home_posts(): string
    {
        return 'public.home.posts.v1';
    }
}

if (! function_exists('cache_key_home_featured_teacher')) {
    function cache_key_home_featured_teacher(): string
    {
        return 'public.home.featured_teacher.v1';
    }
}

if (! function_exists('cache_key_home_teacher_stats')) {
    function cache_key_home_teacher_stats(): string
    {
        return 'public.home.teacher_stats.v1';
    }
}

if (! function_exists('cache_key_public_post_categories')) {
    function cache_key_public_post_categories(): string
    {
        return 'public.posts.categories.v1';
    }
}

if (! function_exists('cache_namespace_version_key')) {
    function cache_namespace_version_key(string $namespace): string
    {
        return 'cache.namespace_version.'.$namespace;
    }
}

if (! function_exists('cache_namespace_version')) {
    function cache_namespace_version(string $namespace): int
    {
        $key = cache_namespace_version_key($namespace);

        if (! \Illuminate\Support\Facades\Cache::has($key)) {
            \Illuminate\Support\Facades\Cache::forever($key, 1);
        }

        return (int) \Illuminate\Support\Facades\Cache::get($key, 1);
    }
}

if (! function_exists('bump_cache_namespace_version')) {
    function bump_cache_namespace_version(string $namespace): int
    {
        $nextVersion = cache_namespace_version($namespace) + 1;
        \Illuminate\Support\Facades\Cache::forever(cache_namespace_version_key($namespace), $nextVersion);

        return $nextVersion;
    }
}

if (! function_exists('cache_key_public_courses_page')) {
    function cache_key_public_courses_page(int $page = 1): string
    {
        return 'public.courses.page.'.$page.'.v'.cache_namespace_version('public_courses');
    }
}

if (! function_exists('cache_key_public_course_show')) {
    function cache_key_public_course_show(int $courseId): string
    {
        return 'public.courses.show.'.$courseId.'.v'.cache_namespace_version('public_courses');
    }
}

if (! function_exists('cache_key_public_exams_page')) {
    function cache_key_public_exams_page(int $page = 1): string
    {
        return 'public.exams.page.'.$page.'.v'.cache_namespace_version('public_exams');
    }
}

if (! function_exists('cache_key_public_calendar_page')) {
    function cache_key_public_calendar_page(int $year, int $page = 1): string
    {
        return 'public.calendar.year.'.$year.'.page.'.$page.'.v'.cache_namespace_version('public_calendar');
    }
}

if (! function_exists('cache_key_public_calendar_counts')) {
    function cache_key_public_calendar_counts(int $year): string
    {
        return 'public.calendar.year.'.$year.'.counts.v'.cache_namespace_version('public_calendar');
    }
}

if (! function_exists('forget_public_content_caches')) {
    function forget_public_content_caches(): void
    {
        \Illuminate\Support\Facades\Cache::forget(cache_key_home_posts());
        \Illuminate\Support\Facades\Cache::forget(cache_key_public_post_categories());
    }
}

if (! function_exists('forget_public_teacher_caches')) {
    function forget_public_teacher_caches(): void
    {
        \Illuminate\Support\Facades\Cache::forget(cache_key_home_featured_teacher());
        \Illuminate\Support\Facades\Cache::forget(cache_key_home_teacher_stats());
        \Illuminate\Support\Facades\Cache::forget('teacher_page_stats');
        \Illuminate\Support\Facades\Cache::forget('teacher_all_subjects');
        bump_cache_namespace_version('public_teachers');
        bump_cache_namespace_version('public_courses');
    }
}

if (! function_exists('forget_public_course_caches')) {
    function forget_public_course_caches(): void
    {
        bump_cache_namespace_version('public_courses');
    }
}

if (! function_exists('forget_public_exam_caches')) {
    function forget_public_exam_caches(): void
    {
        bump_cache_namespace_version('public_exams');
    }
}

if (! function_exists('forget_public_calendar_caches')) {
    function forget_public_calendar_caches(): void
    {
        bump_cache_namespace_version('public_calendar');
    }
}

if (! function_exists('supported_locales')) {
    function supported_locales(): array
    {
        return [
            'uz' => 'UZ',
            'en' => 'EN',
            'ru' => 'RU',
        ];
    }
}

if (! function_exists('current_locale')) {
    function current_locale(): string
    {
        $locale = (string) app()->getLocale();

        return array_key_exists($locale, supported_locales())
            ? $locale
            : (string) config('app.locale', 'uz');
    }
}

if (! function_exists('localized_model_value')) {
    function localized_model_value($model, string $field, ?string $locale = null, bool $fallback = true): string
    {
        if (! is_object($model)) {
            return '';
        }

        if (! $model) {
            return '';
        }

        $locale = $locale ?: current_locale();
        $baseValue = trim((string) data_get($model, $field));

        if ($locale === 'uz') {
            return $baseValue;
        }

        $localizedValue = trim((string) data_get($model, $field.'_'.$locale));
        if ($localizedValue !== '') {
            return $localizedValue;
        }

        return $fallback ? $baseValue : '';
    }
}

if (! function_exists('localized_post_kind_label')) {
    function localized_post_kind_label(?string $key, ?string $locale = null): string
    {
        $key = $key ?: 'general';
        $meta = config('post_kinds.'.$key, []);
        $locale = $locale ?: current_locale();

        $localizedLabel = data_get($meta, 'label.'.$locale);
        if (filled($localizedLabel)) {
            return (string) $localizedLabel;
        }

        $fallbackLabel = data_get($meta, 'label.uz', data_get($meta, 'label'));

        return filled($fallbackLabel) ? (string) $fallbackLabel : $key;
    }
}

if (! function_exists('sanitize_exam_rich_text')) {
    function sanitize_exam_rich_text(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        $allowedTags = ['p', 'br', 'strong', 'b', 'em', 'i', 'u', 'mark', 'small', 'sub', 'sup', 'ul', 'ol', 'li', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td'];
        $allowedAttributes = [
            'table' => ['border', 'cellpadding', 'cellspacing'],
            'th' => ['colspan', 'rowspan', 'scope'],
            'td' => ['colspan', 'rowspan'],
        ];

        $hasSupportedHtml = preg_match('/<(\/?(p|br|strong|b|em|i|u|mark|small|sub|sup|ul|ol|li|table|thead|tbody|tfoot|tr|th|td))\b/i', $value) === 1;
        if (! $hasSupportedHtml) {
            return $value;
        }

        if (! class_exists(\DOMDocument::class)) {
            return trim(strip_tags($value, '<'.implode('><', $allowedTags).'>'));
        }

        $previousLibxml = libxml_use_internal_errors(true);
        $document = new \DOMDocument('1.0', 'UTF-8');
        $document->preserveWhiteSpace = false;

        $loaded = @$document->loadHTML(
            '<?xml encoding="utf-8" ?><div>'.$value.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );

        if (! $loaded) {
            libxml_clear_errors();
            libxml_use_internal_errors($previousLibxml);

            return trim(strip_tags($value, '<'.implode('><', $allowedTags).'>'));
        }

        $root = $document->getElementsByTagName('div')->item(0);
        if ($root instanceof \DOMNode) {
            sanitize_exam_rich_text_node($root, $allowedTags, $allowedAttributes);
        }

        $sanitized = '';
        if ($root instanceof \DOMNode) {
        foreach (iterator_to_array($root->childNodes) as $childNode) {
            $sanitized .= $document->saveHTML($childNode);
        }
        }

        libxml_clear_errors();
        libxml_use_internal_errors($previousLibxml);

        return trim($sanitized);
    }
}

if (! function_exists('sanitize_exam_rich_text_node')) {
    function sanitize_exam_rich_text_node(\DOMNode $parent, array $allowedTags, array $allowedAttributes): void
    {
        foreach (iterator_to_array($parent->childNodes) as $childNode) {
        if ($childNode->nodeType === XML_COMMENT_NODE) {
            $parent->removeChild($childNode);

            continue;
        }

        if ($childNode->nodeType === XML_TEXT_NODE) {
            continue;
        }

        if ($childNode->nodeType !== XML_ELEMENT_NODE) {
            $parent->removeChild($childNode);

            continue;
        }

        $tagName = strtolower($childNode->nodeName);

            if (! in_array($tagName, $allowedTags, true)) {
                if (in_array($tagName, ['script', 'style', 'iframe', 'object', 'embed', 'link', 'meta'], true)) {
                    $parent->removeChild($childNode);

                    continue;
                }

                while ($childNode->firstChild) {
                    $parent->insertBefore($childNode->firstChild, $childNode);
                }

                $parent->removeChild($childNode);

                continue;
            }

            if ($childNode->hasAttributes()) {
                foreach (iterator_to_array($childNode->attributes) as $attribute) {
                    $attributeName = strtolower($attribute->nodeName);
                    $attributeValue = trim((string) $attribute->nodeValue);
                    $tagAllowedAttributes = $allowedAttributes[$tagName] ?? [];

                    if (str_starts_with($attributeName, 'on') || ! in_array($attributeName, $tagAllowedAttributes, true)) {
                        /** @var \DOMElement $childNode */
                        $childNode->removeAttribute($attribute->nodeName);

                        continue;
                    }

                    if (in_array($attributeName, ['border', 'cellpadding', 'cellspacing', 'colspan', 'rowspan'], true)
                        && preg_match('/^\d{1,2}$/', $attributeValue) !== 1) {
                        /** @var \DOMElement $childNode */
                        $childNode->removeAttribute($attribute->nodeName);

                        continue;
                    }

                    if ($attributeName === 'scope'
                        && ! in_array(strtolower($attributeValue), ['col', 'row', 'colgroup', 'rowgroup'], true)) {
                        /** @var \DOMElement $childNode */
                        $childNode->removeAttribute($attribute->nodeName);
                    }
                }
            }

            sanitize_exam_rich_text_node($childNode, $allowedTags, $allowedAttributes);
        }
    }
}

if (! function_exists('render_exam_rich_text')) {
    function render_exam_rich_text(?string $value): \Illuminate\Support\HtmlString
    {
        $value = trim((string) $value);
        if ($value === '') {
            return new \Illuminate\Support\HtmlString('');
        }

        // Xavfsiz HTML teglar ro'yxati (faqat formatlash uchun)
        $allowedTags = '<b><strong><i><em><u><s><sub><sup><ol><li><ul><br><p><span><pre><code><blockquote><h1><h2><h3><h4><h5><h6>';

        // Script/style bloklarini mazmuni bilan birga butunlay olib tashlash.
        $value = (string) preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $value);

        $containsHtml = preg_match('/<[^>]+>/', $value) === 1;
        $html = $containsHtml
            ? strip_tags($value, $allowedTags)
            : nl2br(e($value));

        // Ruxsat etilgan teglardagi xavfli atributlarni olib tashlash (onclick, onerror, javascript: ...).
        $html = (string) preg_replace('/\son[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = (string) preg_replace('/(?:javascript|vbscript)\s*:/i', '', $html);

        return new \Illuminate\Support\HtmlString($html);
    }
}

if (! function_exists('uz_phone_input_pattern')) {
    function uz_phone_input_pattern(): string
    {
        // +998 yozmasa ham qabul qiladi
        return '(?:\+?998[\s-]?)?[\d\s\-]{9,12}';
    }
}

if (! function_exists('uz_phone_validation_message')) {
    function uz_phone_validation_message(): string
    {
        return (string) __('public.common.phone_format');
    }
}

if (! function_exists('uz_phone_input_title')) {
    function uz_phone_input_title(): string
    {
        return uz_phone_validation_message();
    }
}

if (! function_exists('uz_phone_rules')) {
    function uz_phone_rules(bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'max:20',
            'regex:/^'.uz_phone_input_pattern().'$/',
        ];
    }
}

if (! function_exists('uz_phone_normalize')) {
    function uz_phone_normalize(?string $phone): ?string
    {
        if ($phone === null) {
            return null;
        }

        $phone = trim($phone);
        if ($phone === '') {
            return null;
        }

        $phone = preg_replace('/[^\d+]+/', '', $phone);

        // Agar +998 yo'q bo'lsa — avtomatik qo'sh
        if (! str_starts_with($phone, '+')) {
            if (strlen($phone) === 12 && str_starts_with($phone, '998')) {
                $phone = '+' . $phone;
            } elseif (strlen($phone) === 9 && preg_match('/^\d{9}$/', $phone)) {
                $phone = '+998' . $phone;
            }
        }

        return $phone;
    }
}

if (! function_exists('uz_phone_format')) {
    function uz_phone_format(?string $phone): ?string
    {
        $normalized = uz_phone_normalize($phone);
        if ($normalized === null) {
            return null;
        }

        return $normalized;
    }
}

if (! function_exists('school_grade_map')) {
    /**
     * Maktabdagi barcha faol rasmiy sinflar ro'yxati.
     */
    function school_grade_map(): array
    {
        if (\Illuminate\Support\Facades\Schema::hasTable('school_classes')) {
            return \Illuminate\Support\Facades\Cache::remember('school_classes.active_map.v1', now()->addMinutes(10), function (): array {
                return \App\Models\SchoolClass::activeMap();
            });
        }

        return [
            1 => ['A', 'B', 'D', 'E', 'G', 'K', 'V'],
            2 => ['A', 'B', 'D', 'E', 'G', 'K', 'V', 'Z'],
            3 => ['A', 'B', 'D', 'E', 'G', 'V'],
            4 => ['A', 'B', 'D', 'E', 'G', 'K', 'V'],
            5 => ['A', 'B', 'D', 'E', 'G', 'V', 'V UT/ДО'],
            6 => ['A', 'B', 'G', 'V', 'V UT/ДО'],
            7 => ['A', 'B', 'D', 'G', 'V'],
            8 => ['A', 'B', 'D', 'G', 'V'],
            9 => ['A', 'B', 'D', 'G', 'V'],
            10 => ['B', 'D', 'E', 'V'],
            11 => ['A', 'A UT/ДО', 'B', 'D', 'E', 'V'],
        ];
    }
}

if (! function_exists('forget_school_grade_cache')) {
    function forget_school_grade_cache(): void
    {
        \Illuminate\Support\Facades\Cache::forget('school_classes.active_map.v1');
        \Illuminate\Support\Facades\Cache::forget('school_classes.active_names.v1');
        \Illuminate\Support\Facades\Cache::forget('school_classes.full_names.v1');
    }
}

if (! function_exists('full_school_grade_names')) {
    function full_school_grade_names(): array
    {
        if (! \Illuminate\Support\Facades\Schema::hasTable('school_classes')) {
            return [];
        }

        return \Illuminate\Support\Facades\Cache::remember('school_classes.full_names.v1', now()->addMinutes(5), function (): array {
            $studentCounts = \App\Models\User::query()
                ->selectRaw('grade, COUNT(*) as aggregate')
                ->whereNotNull('grade')
                ->where('grade', '!=', '')
                ->where('is_parent', false)
                ->whereHas('roleRelation', fn ($q) => $q->where('name', \App\Models\User::ROLE_USER))
                ->groupBy('grade')
                ->pluck('aggregate', 'grade')
                ->all();

            $fullClasses = [];
            $classes = \App\Models\SchoolClass::query()
                ->active()
                ->whereNotNull('max_students')
                ->where('max_students', '>', 0)
                ->get();

            foreach ($classes as $schoolClass) {
                $name = $schoolClass->display_name;
                $count = (int) ($studentCounts[$name] ?? 0);
                if ($count >= (int) $schoolClass->max_students) {
                    $fullClasses[] = $name;
                }
            }

            return $fullClasses;
        });
    }
}

if (! function_exists('school_grade_sections')) {
    /**
     * Sinflar jadvali ustunlari: asosiy harflar + bazadagi qo'shimcha guruhlar
     * (masalan "V UT/ДО"). Aks holda bunday guruhlar uchun katak chiqmay,
     * ularni imtihonga biriktirib bo'lmaydi.
     */
    function school_grade_sections(): array
    {
        $sections = ['A', 'B', 'D', 'E', 'G', 'K', 'V', 'Z'];

        foreach (school_grade_map() as $gradeSections) {
            foreach ($gradeSections as $section) {
                $section = (string) $section;
                if ($section !== '' && ! in_array($section, $sections, true)) {
                    $sections[] = $section;
                }
            }
        }

        return $sections;
    }
}

if (! function_exists('school_grade_grouped_options')) {
    function school_grade_grouped_options(): array
    {
        $groups = [];
        $map = school_grade_map();

        foreach ($map as $gradeNumber => $sections) {
            $groupLabel = $gradeNumber.'-sinf';
            $groups[$groupLabel] = [];

            foreach ($sections as $section) {
                $value = $gradeNumber.'-'.$section;
                $groups[$groupLabel][$value] = $value;
            }
        }

        return $groups;
    }
}

if (! function_exists('school_student_grade_options')) {
    function school_student_grade_options(): array
    {
        return collect(school_grade_grouped_options())
            ->flatMap(static fn ($options) => array_keys($options))
            ->values()
            ->all();
    }
}

if (! function_exists('school_grade_options')) {
    function school_grade_options(): array
    {
        $options = school_student_grade_options();

        $options[] = 'TEACHER';

        return $options;
    }
}

if (! function_exists('school_grade_validation_message')) {
    function school_grade_validation_message(): string
    {
        return "Sinf ro'yxatdan tanlanishi kerak.";
    }
}

if (! function_exists('normalize_school_grade')) {
    function normalize_school_grade(mixed $grade): ?string
    {
        if (! is_scalar($grade)) {
            return null;
        }

        $grade = mb_strtoupper(trim((string) $grade), 'UTF-8');
        if ($grade === '') {
            return null;
        }

        $grade = preg_replace('/\s+/u', ' ', $grade) ?? $grade;

        if (preg_match('/^(\d{1,2})\s*[-_]\s*(.+)$/u', $grade, $matches) === 1) {
            $section = \App\Models\SchoolClass::normalizeSection($matches[2]);

            return $section !== '' ? $matches[1].'-'.$section : null;
        }

        if (preg_match('/^(\d{1,2})\s*[\/\\\\]?\s*([A-Z])$/u', $grade, $matches) === 1) {
            return $matches[1].'-'.$matches[2];
        }

        return $grade;
    }
}

if (! function_exists('normalize_school_grade_list')) {
    /**
     * @param $grades
     * @return array
     */
    function normalize_school_grade_list($grades): array
    {
        if ($grades === null) {
            return [];
        }

        if (! is_array($grades) && ! $grades instanceof \Traversable) {
            $grades = [$grades];
        }

        $gradeOrder = array_flip(school_grade_options());

        return collect($grades)
            ->map(static fn ($grade) => is_scalar($grade) ? normalize_school_grade((string) $grade) : null)
            ->filter(static fn ($grade) => $grade !== null && isset($gradeOrder[$grade]))
            ->unique()
            ->sortBy(static fn ($grade) => $gradeOrder[$grade])
            ->values()
            ->all();
    }
}

if (! function_exists('sanitize_plain_text')) {
    /**
     * Foydalanuvchi matnidan HTML/script va boshqaruv belgilarini olib tashlash (XSS oldini olish).
     */
    function sanitize_plain_text(?string $value): string
    {
        $value = (string) ($value ?? '');
        $value = strip_tags($value);
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';

        return trim($value);
    }
}

if (! function_exists('turnstile_site_key')) {
    function turnstile_site_key(): ?string
    {
        $key = config('services.turnstile.site_key');

        return is_string($key) && $key !== '' ? $key : null;
    }
}

if (! function_exists('turnstile_enabled')) {
    function turnstile_enabled(): bool
    {
        return (bool) config('services.turnstile.enabled') && turnstile_site_key() !== null;
    }
}

if (! function_exists('linkify_text')) {
    /**
     * Oddiy matn ichidagi http(s):// va www. havolalarini bosiladigan <a> ga aylantiradi.
     * Matn allaqachon e() bilan ekranlangan bo'lishi kerak. Mavjud HTML teglar va
     * <a>...</a> bloklari o'zgartirilmaydi.
     */
    function linkify_text(?string $text): string
    {
        $text = (string) ($text ?? '');

        if ($text === '' || (stripos($text, 'http') === false && stripos($text, 'www.') === false)) {
            return $text;
        }

        $parts = preg_split('/(<a\b[^>]*>.*?<\/a>|<[^>]+>)/is', $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            return $text;
        }

        foreach ($parts as $index => $part) {
            if ($part === '' || $part[0] === '<') {
                continue;
            }

            $parts[$index] = (string) preg_replace_callback(
                '~\b((?:https?://|www\.)[^\s<>"\']+)~iu',
                static function (array $m): string {
                    $url = $m[1];
                    $suffix = '';

                    // Oxiridagi tinish belgilari havola ichiga kirmaydi.
                    while ($url !== '' && str_contains('.,;:!?*', substr($url, -1))) {
                        $suffix = substr($url, -1).$suffix;
                        $url = substr($url, 0, -1);
                    }

                    // Yopuvchi qavs matnga tegishli bo'lsa (masalan "(https://...)"), uni ajratamiz.
                    foreach ([')' => '(', ']' => '[', '}' => '{'] as $close => $open) {
                        while (str_ends_with($url, $close) && substr_count($url, $close) > substr_count($url, $open)) {
                            $suffix = $close.$suffix;
                            $url = substr($url, 0, -1);
                        }
                    }

                    if ($url === '') {
                        return $m[0];
                    }

                    $href = stripos($url, 'www.') === 0 ? 'https://'.$url : $url;
                    $href = html_entity_decode($href, ENT_QUOTES | ENT_HTML5, 'UTF-8');

                    return '<a href="'.e($href).'" class="auto-link" target="_blank" rel="noopener noreferrer">'.$url.'</a>'.$suffix;
                },
                $part
            );
        }

        return implode('', $parts);
    }
}
if (! function_exists('highlight_entities')) {
    /**
     * Matndagi yillar, maktab nomlari, ko'cha nomlarini ajratib ko'rsatadi.
     * 
     * @param string $text
     * @return string
     */
    function highlight_entities(?string $text): string
    {
        $text = (string) ($text ?? '');
        
        if ($text === '') {
            return $text;
        }
        
        // HTML tag'larni saqlab qolish
        $placeholders = [];
        $counter = 0;
        
        // Barcha HTML tag'larni va mavjud havolalarni vaqtinchalik olib tashlash
        $text = preg_replace_callback('/(<a\b[^>]*>.*?<\/a>|<[^>]+>)/is', function ($matches) use (&$placeholders, &$counter) {
            $key = '___PLACEHOLDER_' . $counter . '___';
            $placeholders[$key] = $matches[0];
            $counter++;
            return $key;
        }, $text);
        
        // 1. Yillarni ajratib ko'rsatish (1900-2099)
        $text = preg_replace(
            '/\b(19[0-9]{2}|20[0-9]{2})\b/',
            '<span class="entity-highlight entity-year">$1</span>',
            $text
        );
        
        // 2. Maktab nomlarini ajratib ko'rsatish (masalan: 81-maktab, 81-IDUM, 12-maktab)
        $text = preg_replace(
            '/\b(\d{1,3}[\s-]*(?:maktab|IDUM|DTM|UMI|kollej|licey))\b/i',
            '<span class="entity-highlight entity-school">$1</span>',
            $text
        );
        
        // 3. Ko'cha nomlarini ajratib ko'rsatish (masalan: Amir Temur ko'chasi, Mustaqillik prospekti)
        $streetKeywords = ['ko'.'chasi', 'ko'.'cha', 'prospekti', 'prospekt', 'xiyoboni', 'xiyoban', "bog'i", 'bog', 'maydoni', 'maydon', 'tumani', 'tuman'];
        foreach ($streetKeywords as $kw) {
            $text = preg_replace(
                '/(\w+(?:\s+\w+)*\s+' . preg_quote($kw, '/') . ')/u',
                '<span class="entity-highlight entity-street">$1</span>',
                $text
            );
        }
        
        // 4. Shahar nomlarini ajratib ko'rsatish (Toshkent, Samarqand, Buxoro)
        $cities = ['Toshkent', 'Samarqand', 'Buxoro', 'Qarshi', 'Namangan', 'Andijon', 'Farg\'ona', 'Urganch', 'Nukus', 'Termez', 'Jizzax', 'Navoiy', 'Guliston', 'Marg\'ilon', 'Kokand', 'Denau', 'Chirchiq', 'Almalyk', 'Bekabad', 'Kogon'];
        $cityPattern = '/\b(' . implode('|', $cities) . ')\b/';
        $text = preg_replace(
            $cityPattern,
            '<span class="entity-highlight entity-city">$1</span>',
            $text
        );
        
        // 5. Telefon raqamlarini ajratib ko'rsatish
        $text = preg_replace(
            '/\b(\+998[\s-]?\d{2}[\s-]?\d{3}[\s-]?\d{2}[\s-]?\d{2})\b/',
            '<span class="entity-highlight entity-phone">$1</span>',
            $text
        );
        
        // Vaqtinchalik placeholder'larni qaytarish
        $text = str_replace(array_keys($placeholders), array_values($placeholders), $text);
        
        return $text;
    }
}
