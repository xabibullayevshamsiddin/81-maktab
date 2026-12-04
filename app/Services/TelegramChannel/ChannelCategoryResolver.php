<?php

namespace App\Services\TelegramChannel;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

/**
 * Kanal postining mavzusiga mos kategoriyani topadi; mosi bo'lmasa — yaratadi.
 *
 * Tartib:
 *   1. Mavzu lug'ati: matndagi kalit so'zlar bo'yicha eng ko'p mos kelgan mavzu (Sport, Olimpiada va yutuqlar ...).
 *   2. Mavzu topilmasa — postdagi birinchi mazmunli hashtag (#robototexnika → "Robototexnika").
 *   3. Hech narsa topilmasa — umumiy "Yangiliklar".
 * Har bosqichda avval mavjud kategoriya qidiriladi (nomi o'xshashi ham: "Sport yangiliklari" ← sport),
 * topilmasa yangisi yaratiladi. Shu sababli bir mavzu uchun ikkinchi kategoriya paydo bo'lmaydi.
 */
class ChannelCategoryResolver
{
    public const DEFAULT_NAME = 'Yangiliklar';

    /**
     * Mavzu => [o'zbekcha nomi, inglizcha nomi, kalit so'z o'zaklari].
     * O'zaklar kichik harfda; so'z boshidan solishtiriladi ("musobaqa" → "musobaqada", "musobaqalar").
     */
    private const TOPICS = [
        'sport' => ['Sport', 'Sports', [
            'sport', 'futbol', 'basketbol', 'voleybol', 'shaxmat', 'kurash', 'karate', 'boks', 'yugurish', 'suzish',
            'musobaqa', 'chempion', 'turnir', 'jismoniy tarbiya', 'спорт', 'футбол', 'соревнован', 'турнир', 'чемпион',
        ]],
        'achievements' => ["Olimpiada va yutuqlar", 'Olympiads and achievements', [
            'olimpiada', "g'olib", 'sovrin', 'yutuq', 'faxriy', 'diplom', 'medal', 'tanlov', "o'rinni", "1-o'rin", "2-o'rin", "3-o'rin",
            'олимпиад', 'победител', 'призёр', 'призер', 'награ', 'конкурс',
        ]],
        'events' => ['Tadbirlar', 'Events', [
            'bayram', 'tadbir', 'konsert', 'marosim', 'festival', 'tantana', 'navro', 'mustaqillik kuni',
            'yangi yil', "so'nggi qo'ng'iroq", 'праздник', 'мероприят', 'концерт', 'торжеств',
        ]],
        'announcements' => ["E'lonlar", 'Announcements', [
            "e'lon", 'diqqat', 'hurmatli ota-onalar', "ma'lum qilamiz", 'eslatma', "ta'til", 'jadval', 'qabul',
            'hujjat', 'объявлен', 'внимание', 'уважаемые родители', 'каникул', 'расписан',
        ]],
        'education' => ["Ta'lim", 'Education', [
            'dars', 'imtihon', 'test', "o'quv", 'fan ', 'kurs', 'saboq', 'darslik', "to'garak", 'repetitor',
            'урок', 'экзамен', 'учеб', 'кружок',
        ]],
        'spirituality' => ["Ma'naviyat", 'Spirituality', [
            "ma'naviyat", "ma'rifat", 'tarbiya', 'vatanparvar', 'kitobxon', 'kitob', 'adabiyot', 'shoir', 'yozuvchi',
            'духовн', 'воспитан', 'книг', 'литератур',
        ]],
        'trips' => ['Ekskursiyalar', 'Excursions', [
            'ekskursiya', 'sayohat', 'muzey', 'teatr', 'safar', 'экскурси', 'музей', 'театр', 'поездк',
        ]],
    ];

    /** Kategoriya uchun yaroqsiz (brend yoki umumiy) hashtag'lar. */
    private const IGNORED_TAGS = ['maktab', 'school', 'idum', 'yangilik', 'news', 'xabar', 'uzbekistan', 'toshkent', 'tashkent', 'uchtepa'];

    /** @var array<string, Category>|null */
    private ?array $cache = null;

    public function resolve(string $text, ?string $channelUsername = null): Category
    {
        $topic = $this->detectTopic($text);
        if ($topic !== null) {
            [$name, $nameEn, $keywords] = self::TOPICS[$topic];

            return $this->findSimilar($name, $keywords) ?? $this->create($name, $nameEn);
        }

        $tag = $this->topicHashtag($text, $channelUsername);
        if ($tag !== null) {
            $name = Str::ucfirst(str_replace('_', ' ', $tag));

            return $this->findSimilar($name, [mb_strtolower($tag)]) ?? $this->create(Str::limit($name, 60, ''), null);
        }

        return $this->findSimilar(self::DEFAULT_NAME, ['yangilik', 'umumiy', 'news'])
            ?? $this->create(self::DEFAULT_NAME, 'News');
    }

    /** Eng ko'p kalit so'zi mos kelgan mavzu; birortasi ham mos kelmasa null. */
    public function detectTopic(string $text): ?string
    {
        $haystack = ' '.$this->normalize($text).' ';
        $best = null;
        $bestScore = 0;

        foreach (self::TOPICS as $key => [, , $keywords]) {
            $score = 0;
            foreach ($keywords as $keyword) {
                $score += preg_match_all('/(?<![\p{L}\p{N}])'.preg_quote($this->normalize($keyword), '/').'/u', $haystack);
            }
            if ($score > $bestScore) {
                $best = $key;
                $bestScore = $score;
            }
        }

        return $best;
    }

    private function topicHashtag(string $text, ?string $channelUsername): ?string
    {
        $control = array_merge(...array_values(ChannelText::CONTROL_TAGS));
        $channel = mb_strtolower(ltrim((string) $channelUsername, '@'));

        foreach (ChannelText::hashtags($text) as $tag) {
            if (in_array($tag, $control, true) || $tag === $channel || preg_match('/^\d/u', $tag) || mb_strlen($tag) < 3) {
                continue;
            }
            foreach (self::IGNORED_TAGS as $ignored) {
                if (str_contains($tag, $ignored)) {
                    continue 2;
                }
            }

            return $tag;
        }

        return null;
    }

    /**
     * @param  list<string>  $keywords
     */
    private function findSimilar(string $name, array $keywords): ?Category
    {
        $wanted = $this->normalize($name);

        foreach ($this->categories() as $normalized => $category) {
            if ($normalized === $wanted) {
                return $category;
            }
        }

        // "Sport yangiliklari", "Sport va salomatlik" kabi mavjud kategoriyalar ham shu mavzu hisoblanadi.
        foreach ($this->categories() as $normalized => $category) {
            foreach (array_merge([$wanted], array_map(fn ($k) => $this->normalize($k), $keywords)) as $needle) {
                if (mb_strlen($needle) >= 4 && preg_match('/(?<![\p{L}\p{N}])'.preg_quote($needle, '/').'/u', $normalized)) {
                    return $category;
                }
            }
        }

        return null;
    }

    private function create(string $name, ?string $nameEn): Category
    {
        try {
            $category = Category::query()->create(['name' => $name, 'name_en' => $nameEn]);
        } catch (QueryException $e) {
            // Parallel import bir vaqtda yaratgan bo'lsa (nom yagona) — mavjudini olamiz.
            $category = Category::query()->where('name', $name)->first() ?? throw $e;
        }

        $this->cache = null;

        return $category;
    }

    /** @return array<string, Category> normallashtirilgan nom => kategoriya */
    private function categories(): array
    {
        if ($this->cache === null) {
            $this->cache = [];
            foreach (Category::query()->orderBy('id')->get(['id', 'name', 'name_en']) as $category) {
                $this->cache[$this->normalize((string) $category->name)] ??= $category;
            }
        }

        return $this->cache;
    }

    private function normalize(string $value): string
    {
        $value = mb_strtolower($value);
        $value = str_replace(['ʻ', 'ʼ', '’', '‘', '`', '´'], "'", $value);

        return trim(preg_replace('/\s+/u', ' ', $value) ?? $value);
    }
}
