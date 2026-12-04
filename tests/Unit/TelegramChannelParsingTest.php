<?php

namespace Tests\Unit;

use App\Services\TelegramChannel\ChannelPostClassifier;
use App\Services\TelegramChannel\ChannelText;
use App\Services\TelegramChannel\EventDateParser;
use Carbon\CarbonImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TelegramChannelParsingTest extends TestCase
{
    private function ref(): CarbonImmutable
    {
        // Post qo'yilgan vaqt: 2026-yil 4-dekabr, Toshkent.
        return CarbonImmutable::create(2026, 12, 4, 9, 0, 0, 'Asia/Tashkent');
    }

    /** @return array<string, array{0: string, 1: ?string, 2: ?string}> */
    public static function dates(): array
    {
        return [
            'lotin, chiziqcha' => ['15-dekabr kuni soat 10:00 da yig\'ilish', '2026-12-15', '10:00'],
            'lotin, -da qo\'shimchasi' => ['20 dekabrda tadbir', '2026-12-20', null],
            'oy oldin' => ['Dekabr 25 bayram kechasi', '2026-12-25', null],
            'yil yozilmagan, keyingi yil' => ['15-yanvar imtihon', '2027-01-15', null],
            'aniq yil' => ['3-mart 2027-yil olimpiada', '2027-03-03', null],
            'nuqtali' => ['Majlis 18.12.2026 soat 14.30 da', '2026-12-18', '14:30'],
            'nuqtali qisqa' => ['18.12 da uchrashuv', '2026-12-18', null],
            'ISO' => ['Sana: 2026-12-28', '2026-12-28', null],
            'kirill o\'zbek' => ['15-декабр куни тадбир', '2026-12-15', null],
            'rus' => ['Собрание состоится 22 декабря в 16:00', '2026-12-22', '16:00'],
            'ertaga' => ['Ertaga soat 9:00 da dars bo\'lmaydi', '2026-12-05', '09:00'],
            'apostrof turlari' => ["Sentabr oʻrniga 1-sentabr", '2027-09-01', null],
            '"bugungi" sana emas' => ['Bugungi darsda o\'quvchilar faol qatnashdi', null, null],
            'bugun alohida so\'z' => ['Bugun soat 15:00 da uchrashuv', '2026-12-04', '15:00'],
            'faqat vaqt' => ['Dars soat 10:30 da boshlandi', null, null],
        ];
    }

    #[DataProvider('dates')]
    public function test_parses_dates_in_uzbek_and_russian(string $text, ?string $expectedDate, ?string $expectedTime): void
    {
        $result = (new EventDateParser())->parse($text, $this->ref());

        if ($expectedDate === null) {
            $this->assertNull($result, "«{$text}» da sana topilmasligi kerak edi");

            return;
        }

        $this->assertNotNull($result, "«{$text}» da sana topilmadi");
        $this->assertSame($expectedDate, $result['date']->toDateString());
        $this->assertSame($expectedTime, $result['time']);
    }

    /** @return array<string, array{0: string, 1: string}> */
    public static function classifications(): array
    {
        return [
            'oddiy yangilik' => ["Maktabimiz o'quvchilari viloyat olimpiadasida g'olib bo'ldi!\nTabriklaymiz!", 'news'],
            'tadbir + sana' => ["Hurmatli ota-onalar!\n15-dekabr soat 18:00 da ota-onalar yig'ilishi bo'lib o'tadi.", 'calendar'],
            'o\'tgan sana — yangilik' => ["2-dekabr kuni maktabda bayram tadbiri o'tkazildi", 'news'],
            'sana bor, tadbir so\'zi yo\'q' => ["15-dekabrgacha hujjatlarni topshiring", 'news'],
            '#taqvim sanasiz' => ["Qishki ta'til haqida\n#taqvim", 'calendar'],
            '#yangilik tadbir bo\'lsa ham' => ["20-dekabr kuni konsert bo'lib o'tadi #yangilik", 'news'],
            '#saytga_emas' => ["Ichki xabar o'qituvchilar uchun #saytga_emas", 'skip'],
            'rus tadbir' => ["Уважаемые родители! 22 декабря состоится собрание.", 'calendar'],
        ];
    }

    #[DataProvider('classifications')]
    public function test_classifies_posts(string $text, string $expectedKind): void
    {
        $result = (new ChannelPostClassifier(new EventDateParser()))->classify($text, $this->ref());

        $this->assertSame($expectedKind, $result['kind'], "«{$text}» → {$result['reason']}");
    }

    public function test_calendar_detection_can_be_turned_off(): void
    {
        $text = "15-dekabr soat 18:00 da ota-onalar yig'ilishi bo'lib o'tadi.";
        $result = (new ChannelPostClassifier(new EventDateParser()))->classify($text, $this->ref(), false);

        $this->assertSame('news', $result['kind']);
    }

    public function test_hidden_links_are_kept_with_utf16_offsets(): void
    {
        // "👉" emoji UTF-16 da 2 birlik — offsetlar shunga ko'ra hisoblanadi.
        $text = "👉 Batafsil saytda o'qing";
        $entities = [['type' => 'text_link', 'offset' => 3, 'length' => 8, 'url' => 'https://81-school.uz/post/a']];

        $this->assertSame("👉 Batafsil (https://81-school.uz/post/a) saytda o'qing", ChannelText::applyTextLinks($text, $entities));
    }

    public function test_unsafe_link_schemes_are_ignored(): void
    {
        $entities = [['type' => 'text_link', 'offset' => 0, 'length' => 4, 'url' => 'javascript:alert(1)']];

        $this->assertSame('Bosing', ChannelText::applyTextLinks('Bosing', $entities));
    }

    public function test_title_is_first_meaningful_line_without_emoji_and_hashtags(): void
    {
        $split = ChannelText::splitTitle("\n🎉🎉 Yangi yil bayrami! #maktab81\nBarcha o'quvchilarni tabriklaymiz.\nIkkinchi qator");

        $this->assertSame('Yangi yil bayrami!', $split['title']);
        $this->assertSame("Barcha o'quvchilarni tabriklaymiz.\nIkkinchi qator", $split['body']);
    }

    public function test_long_first_line_is_cut_and_kept_in_body(): void
    {
        $line = str_repeat("Maktabimizda katta tadbir bo'ldi. ", 10);
        $split = ChannelText::splitTitle($line);

        $this->assertLessThanOrEqual(180, mb_strlen($split['title']));
        $this->assertStringContainsString(trim($line), $split['body']);
    }

    public function test_control_tags_are_removed_but_other_hashtags_stay(): void
    {
        $this->assertSame("Konsert #maktab81", ChannelText::withoutControlTags("Konsert #taqvim #maktab81"));
        $this->assertSame('calendar', ChannelText::controlTag('Tadbir #Tadbir'));
        $this->assertNull(ChannelText::controlTag('Oddiy #maktab'));
    }
}
