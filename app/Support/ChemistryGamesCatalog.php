<?php

namespace App\Support;

use Illuminate\Support\Str;

class ChemistryGamesCatalog
{
    public const CATEGORY_SLUG = 'kimyo';

    /**
     * @return list<array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            [
                'slug' => 'kimyo-laboratoriya',
                'title' => 'Virtual Kimyo Laboratoriyasi',
                'short_title' => 'Laboratoriya',
                'tagline' => 'Reaksiya mikseri va tajribalar',
                'description' => 'Kolbada 18 ta real maktab reaksiyasini aralashtirib ko‘ring: gaz ajralishi, rang o‘zgarishi, oltin yomg‘ir cho‘kmasi va 12 ta laboratoriya topshirig‘ini bajaring.',
                'badge' => '18 reaksiya · 12 missiya',
                'grade' => '7–11-sinf',
                'icon' => 'fa-flask-vial',
                'accent' => 'emerald',
                'keywords' => ['kimyo', 'laboratoriya', 'reaksiya', 'kolba', 'tajriba', 'chokma', 'gaz', 'chemistry', 'lab'],
                'category' => [
                    'slug' => self::CATEGORY_SLUG,
                    'name' => 'Kimyo',
                    'color' => 'emerald',
                ],
                'tips' => [
                    '«Missiya rejimi»da berilgan topshiriqqa mos 2 ta moddani javondan tanlang va «Aralashtirish» tugmasini bosing.',
                    '«Erkin tajriba» rejimida istalgan juftliklarni sinab, barcha 18 ta real kimyoviy reaksiyani kashf qiling.',
                    'Har bir muvaffaqiyatli reaksiyada tenglama, vizual effekt (gaz, cho‘kma, issiqlik) va tushuntirish chiqadi.',
                ],
            ],
            [
                'slug' => 'kimyo-davriy-jadval',
                'title' => 'Mendeleyev Ovchisi',
                'short_title' => 'Davriy jadval',
                'tagline' => 'Elementlar sprinti va interaktiv jadval',
                'description' => '60 soniyalik tezkor sprintda elementlarni belgisi, tartib raqami va qiziqarli faktlar orqali toping yoki interaktiv Mendeleyev jadvalidan to‘g‘ri katakchani bosing.',
                'badge' => '36 element · 2 rejim',
                'grade' => '7–11-sinf',
                'icon' => 'fa-atom',
                'accent' => 'indigo',
                'keywords' => ['kimyo', 'mendeleyev', 'davriy', 'jadval', 'element', 'atom', 'belgi', 'periodic', 'table'],
                'category' => [
                    'slug' => self::CATEGORY_SLUG,
                    'name' => 'Kimyo',
                    'color' => 'indigo',
                ],
                'tips' => [
                    '«60 soniya Sprint» rejimida ketma-ket to‘g‘ri javoblar berib x2, x3, x4 kombo ballarini yig‘ing.',
                    '«Jadvaldan top» rejimida so‘ralgan elementning Mendeleyev jadvalidagi aniq o‘rnini topib bosing.',
                    'Sinfingizga mos darajani (7-sinf, 8–9-sinf yoki Olimpiada) yuqoridan tanlashingiz mumkin.',
                ],
            ],
            [
                'slug' => 'kimyo-tenglama-ustasi',
                'title' => 'Tenglama Balans Ustasi',
                'short_title' => 'Tenglamalar',
                'tagline' => 'Jonli atom tarozisi bilan tenglashtirish',
                'description' => 'Kimyoviy reaksiyalar oldiga to‘g‘ri koeffitsiyentlarni qo‘yib, chap va o‘ng tomondagi atomlar sonini jonli tarozida tenglashtiring. 20 ta maktab reaksiyasi.',
                'badge' => '20 tenglama · 3 daraja',
                'grade' => '8–11-sinf',
                'icon' => 'fa-scale-balanced',
                'accent' => 'orange',
                'keywords' => ['kimyo', 'tenglama', 'balans', 'koeffitsiyent', 'reaksiya', 'atom', 'equation'],
                'category' => [
                    'slug' => self::CATEGORY_SLUG,
                    'name' => 'Kimyo',
                    'color' => 'orange',
                ],
                'tips' => [
                    'Har bir modda oldidagi «−» va «+» tugmalari bilan koeffitsiyentni o‘zgartiring — pastdagi atom tarozisi darhol yangilanadi.',
                    'Barcha elementlar yashil rangda tenglashganda (eng kichik butun sonlarda) «Tekshirish» tugmasini bosing.',
                    'Qiynalsangiz «Yordam» tugmasi bitta koeffitsiyentni ko‘rsatib beradi.',
                ],
            ],
            [
                'slug' => 'kimyo-molekula-yiguvchi',
                'title' => 'Molekula Yig‘uvchi',
                'short_title' => 'Molekulalar',
                'tagline' => 'Atomlardan real moddalar yig‘ish',
                'description' => 'Modda nomi va hayotiy vazifasiga qarab atom g‘ishtchalaridan to‘g‘ri kimyoviy formula yig‘ing hamda jonli molyar massani (g/mol) hisoblang.',
                'badge' => '18 modda · Molyar massa',
                'grade' => '7–10-sinf',
                'icon' => 'fa-diagram-project',
                'accent' => 'violet',
                'keywords' => ['kimyo', 'molekula', 'formula', 'molyar', 'massa', 'modda', 'atom', 'molecule'],
                'category' => [
                    'slug' => self::CATEGORY_SLUG,
                    'name' => 'Kimyo',
                    'color' => 'violet',
                ],
                'tips' => [
                    'Yuqorida ko‘rsatilgan moddani (masalan, «Sulfat kislota» yoki «Osh sodasi») hosil qilish uchun pastdagi atom tugmalarini bosing.',
                    'Har bir atom qo‘shilganda kimyoviy formula va molyar massa (g/mol) jonli hisoblanib boradi.',
                    'Ortiqcha atom qo‘shib qo‘ysangiz, formula ustidagi atom chiplarini bosib olib tashlashingiz yoki «Tozalash» tugmasini bosishingiz mumkin.',
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function find(string $slug): ?array
    {
        foreach (self::all() as $game) {
            if ($game['slug'] === $slug) {
                return $game;
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function forCatalog(string $selectedCategory = '', string $q = '', bool $teamOnly = false): array
    {
        if ($teamOnly) {
            return [];
        }

        $category = Str::lower(trim($selectedCategory));
        if ($category !== '' && $category !== self::CATEGORY_SLUG) {
            return [];
        }

        $query = Str::lower(trim($q));
        $games = self::all();

        if ($query === '') {
            return $games;
        }

        return array_values(array_filter($games, function (array $game) use ($query): bool {
            $haystack = Str::lower(implode(' ', array_merge(
                [$game['title'], $game['tagline'], $game['description'], $game['slug']],
                $game['keywords'] ?? []
            )));

            return str_contains($haystack, $query);
        }));
    }
}
