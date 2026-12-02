<?php

namespace App\Support;

class DavraGameVisuals
{
    /**
     * Davra Books platformasida jamoaviy jonli xona (PIN kod) rejimini qo'llab-quvvatlaydigan 30 ta format.
     *
     * @var list<string>
     */
    public const TEAM_TEMPLATES = [
        'quiz',
        'true_false',
        'match_pairs',
        'group_sort',
        'memory',
        'flashcards',
        'boss_battle',
        'space_duel',
        'castle_siege',
        'knowledge_race',
        'tug_of_war',
        'gameshow',
        'balloon_pop',
        'whack',
        'meteor',
        'spin_wheel',
        'open_box',
        'type_answer',
        'pair_or_not',
        'maze_run',
        'cipher_keys',
        'word_path',
        'pair_wires',
        'math_sprint',
        'poll',
        'word_cloud',
        'odd_one_out',
        'bridge_span',
        'word_domino',
        'signal_echo',
    ];

    public static function supportsTeam(?string $template): bool
    {
        $key = strtolower(trim((string) $template));

        return $key !== '' && in_array($key, self::TEAM_TEMPLATES, true);
    }

    /**
     * Davra Books o'yin shablonlari uchun rang mavzusi, animatsiya turi va SVG ikonkalar.
     *
     * @return array{theme: string, anim: string, svg: string, badge_svg: string}
     */
    public static function forTemplate(?string $template, ?string $explicitTheme = null): array
    {
        $key = strtolower(trim((string) $template));
        $customTheme = strtolower(trim((string) $explicitTheme));

        $theme = in_array($customTheme, ['aurora', 'sunset', 'ocean', 'galaxy', 'forest', 'paper'], true)
            ? $customTheme
            : match ($key) {
                'boss_battle', 'math_sprint', 'open_box', 'castle_siege', 'tug_of_war', 'whack', 'knowledge_race' => 'sunset',
                'true_false', 'bridge_span', 'pair_or_not', 'odd_one_out', 'balloon_pop' => 'forest',
                'meteor', 'word_search', 'space', 'space_duel', 'signal_echo', 'memory', 'cipher_keys', 'gameshow' => 'galaxy',
                'globe', 'group_sort', 'spin_wheel', 'pin_image', 'label_image', 'maze_run', 'pair_wires', 'word_cloud' => 'ocean',
                'atlas', 'flashcards', 'crossword', 'poll' => 'paper',
                default => 'aurora',
            };

        $anim = match ($key) {
            'boss_battle', 'castle_siege', 'tug_of_war', 'space_duel' => 'clash',
            'meteor', 'space', 'knowledge_race', 'math_sprint' => 'meteor',
            'spin_wheel', 'globe' => 'spin',
            'signal_echo', 'gameshow', 'whack', 'cipher_keys', 'pair_wires', 'open_box' => 'pulse',
            'memory', 'flashcards', 'match_pairs', 'group_sort', 'anagram', 'crossword', 'word_search', 'atlas', 'maze_run' => 'tilt',
            default => 'float',
        };

        $paths = self::svgPaths($key);

        return [
            'theme' => $theme,
            'anim' => $anim,
            'svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>',
            'badge_svg' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths . '</svg>',
        ];
    }

    public static function normalizeTone(?string $color): string
    {
        $c = strtolower(trim((string) $color));

        return in_array($c, ['amber', 'sky', 'emerald', 'orange', 'violet', 'teal', 'rose', 'cyan', 'indigo', 'lime', 'blue'], true)
            ? $c
            : 'teal';
    }

    public static function subjectIconClass(?string $icon): string
    {
        return match (strtolower(trim((string) $icon))) {
            'globe' => 'fa-solid fa-earth-americas',
            'atom' => 'fa-solid fa-atom',
            'calculator' => 'fa-solid fa-calculator',
            'book' => 'fa-solid fa-book-open',
            'code' => 'fa-solid fa-code',
            'planet' => 'fa-solid fa-meteor',
            'flask' => 'fa-solid fa-flask',
            'landmark' => 'fa-solid fa-landmark',
            'brain' => 'fa-solid fa-brain',
            'leaf' => 'fa-solid fa-leaf',
            'language' => 'fa-solid fa-language',
            default => 'fa-solid fa-graduation-cap',
        };
    }

    private static function svgPaths(string $key): string
    {
        return match ($key) {
            // Bilim jangi — kesishgan qilichlar
            'boss_battle', 'space_duel' => '<path d="M14.5 17.5 3 6V3h3l11.5 11.5"/><path d="m13 19 6-6"/><path d="m16 16 4 4"/><path d="m19 21 2-2"/><path d="M14.5 6.5 18 3h3v3l-3.5 3.5"/><path d="m5 14 4 4"/><path d="m7 17-3 3"/><path d="m3 19 2 2"/>',

            // To'g'ri yoki noto'g'ri — [✓ ×] quti
            'true_false', 'pair_or_not' => '<rect x="3" y="4" width="18" height="16" rx="3"/><path d="m6.5 12 2 2 3.5-4"/><path d="m14.5 10 3 4"/><path d="m17.5 10-3 4"/>',

            // Viktorina — savol belgili bulut
            'quiz' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/><path d="M9.7 9.3a2.4 2.4 0 0 1 4.6.8c0 1.6-2.3 2.1-2.3 3.2"/><circle cx="12" cy="16.2" r=".7" fill="currentColor"/>',

            // Meteorlar — uchuvchi meteorit
            'meteor' => '<path d="M13 3 21 3 14.5 9.5"/><path d="M16 11 21 6"/><path d="M9 5 14 2"/><circle cx="9.5" cy="14.5" r="5.5"/><circle cx="8" cy="13.5" r="1" fill="currentColor"/><circle cx="11.5" cy="16" r=".8" fill="currentColor"/>',

            // Quyosh tizimi — halqali sayyora
            'space' => '<circle cx="12" cy="12" r="5.5"/><path d="M2.5 14.5c2.2 2.4 7.7 1.7 12.2-1.4 4.5-3.1 6.7-7.1 4.6-9.1-1.6-1.5-5.1-.7-8.7 1.2"/><circle cx="18.5" cy="17.5" r="1.2" fill="currentColor"/>',

            // Globus
            'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18"/><path d="M12 3a13.5 13.5 0 0 1 0 18 13.5 13.5 0 0 1 0-18Z"/>',

            // Moslashtirish / Juft simlar
            'match_pairs', 'pair_wires' => '<circle cx="6" cy="7" r="2.5"/><circle cx="18" cy="7" r="2.5"/><circle cx="6" cy="17" r="2.5"/><circle cx="18" cy="17" r="2.5"/><path d="M8.5 7.5 15.5 16.5"/><path d="M8.5 16.5 15.5 7.5"/>',

            // Guruhlarga ajratish / Tartiblang
            'group_sort', 'rank_order' => '<rect x="3" y="4" width="7" height="7" rx="1.5"/><rect x="14" y="4" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="6" rx="1.5"/><rect x="14" y="14" width="7" height="6" rx="1.5"/>',

            // So'z qidiruv
            'word_search' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m21 21-4.8-4.8"/><path d="M8.5 10.5h4"/><path d="M10.5 8.5v4"/>',

            // Gapni to'ldiring / Javobni yozing / Gapni tiklang
            'fill_blank', 'type_answer', 'unjumble' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>',

            // Anagramma / So'zni toping / Harflar so'qmog'i / So'z dominosi
            'anagram', 'word_guess', 'word_path', 'word_domino' => '<rect x="3" y="4" width="8" height="8" rx="2"/><rect x="13" y="12" width="8" height="8" rx="2"/><path d="M5.8 10 7 6.5 8.2 10"/><path d="M6.2 9h1.6"/><path d="M15.5 14.8h3l-3 3.2h3"/><path d="M14 6h4v4"/>',

            // Xotira kartalari / Flesh-kartalar
            'memory', 'flashcards' => '<rect x="3" y="5" width="12" height="15" rx="2"/><path d="M15 8h4a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-9a2 2 0 0 1-2-2v-1"/><path d="M7.5 12.5h3"/><path d="M9 11v3"/>',

            // Omad g'ildiragi
            'spin_wheel' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="2.2"/><path d="M12 3v6.8"/><path d="M12 14.2V21"/><path d="M3 12h6.8"/><path d="M14.2 12H21"/><path d="m5.6 5.6 4.8 4.8"/><path d="m13.6 13.6 4.8 4.8"/><path d="m18.4 5.6-4.8 4.8"/><path d="m10.4 13.6-4.8 4.8"/>',

            // Hisob poygasi / Bilim poygasi / Chaqqon qo'l
            'math_sprint', 'knowledge_race', 'whack' => '<path d="M13 2 4 14h7l-1 8 10-12h-7l0-8Z"/>',

            // Krossvord
            'crossword' => '<rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M15 3v18"/><path d="M3 9h18"/><path d="M3 15h18"/>',

            // Tarix atlasi / Javob labirinti
            'atlas', 'maze_run' => '<polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><path d="M9 3v15"/><path d="M15 6v15"/>',

            // Qal'a mudofaasi
            'castle_siege' => '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="M9 12h6"/><path d="M12 9v6"/>',

            // Sirli qutilar
            'open_box' => '<path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',

            // Sharlar
            'balloon_pop' => '<path d="M12 16c4 0 7-3.1 7-7a7 7 0 1 0-14 0c0 3.9 3 7 7 7Z"/><path d="M10.5 16.5 12 19l1.5-2.5"/><path d="M12 19c0 2-1.5 2.5-1.5 3.5"/>',

            // Shkala / Jonli so'rovnoma
            'slider', 'poll' => '<path d="M4 20V10"/><path d="M10 20V4"/><path d="M16 20v-7"/><path d="M22 20v-4"/>',

            // Rasmni belgilang / Rasmdan toping
            'label_image', 'pin_image' => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-6 6"/><path d="m14 14-2-2-6 6"/>',

            // Bilim shousi
            'gameshow' => '<path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6"/><path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18"/><path d="M4 22h16"/><path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22"/><path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22"/><path d="M18 2H6v7a6 6 0 0 0 12 0V2Z"/>',

            // So'z buluti
            'word_cloud' => '<path d="M17.5 19H9a7 7 0 1 1 6.7-9h1.8a4.5 4.5 0 1 1 0 9Z"/>',

            // Shifr kalitlari
            'cipher_keys' => '<circle cx="8" cy="15" r="4"/><path d="m10.85 12.15 8.65-8.65"/><path d="m18 5 2 2"/><path d="m15 8 2 2"/>',

            // Signal xotirasi
            'signal_echo' => '<path d="M2 12h3l2.5-6 4 12 3-8 2 2h5.5"/>',

            // Arqon tortish / Ketma-ketlik ko'prigi / Ortiqchasini top
            'tug_of_war', 'bridge_span', 'odd_one_out' => '<path d="m18 8 4 4-4 4"/><path d="m6 8-4 4 4 4"/><path d="M2 12h20"/>',

            // Standart
            default => '<path d="M19.4 15a1.7 1.7 0 0 0 .3 1.8l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.8-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1-1.5 1.7 1.7 0 0 0-1.8.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.8 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1"/>',
        };
    }
}
