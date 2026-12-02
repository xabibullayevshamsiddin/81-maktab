<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\ExamImport;
use App\Models\Question;
use App\Models\Role;
use App\Models\User;
use App\Services\ExamImport\Extractors\PdfExtractor;
use App\Services\ExamImport\TextQuestionParser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\Support\BuildsImportFiles;
use Tests\TestCase;

class ExamImportTest extends TestCase
{
    use BuildsImportFiles;
    use RefreshDatabase;

    private const TWO_VARIANT_TEXT = <<<'TXT'
9-sinf matematika — nazorat ishi

1-variant
1. (B – 2). 2 + 2 nechaga teng?
A) 3
B) 4
C) 5
D) 6
2. Kvadrat ildiz √16 = ?
A) 2 B) 4 C) 8 D) 16
3. Quyidagi jumlalardan qaysi biri to'g'ri?
1. Yer yumaloq.
2. Quyosh sovuq.
A) faqat 1
B) faqat 2
C) 1 va 2
D) hech biri

2-variant
1. 3 · 3 = ?
A) 6
B) 9
C) 12
D) 3
2. 10 : 2 = ?
A) 2
B) 3
C) 5
D) 8
3. x² = 9 bo'lsa, x musbat ildizi?
A) 1
B) 2
C) 3
D) 9

Javoblar:
1-variant: 1-B 2-B 3-A
2-variant: 1-B 2-C 3-C
TXT;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        Storage::fake('public');
        config([
            'exam_import.ai.gemini_key' => '',
            'exam_import.ai.groq_key' => '',
            'services.gemini.key' => '',
            'services.groq.key' => '',
        ]);
    }

    public function test_teacher_imports_txt_with_variants_and_answer_key_then_saves_to_exam(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher, ['required_questions' => 10, 'total_points' => 100]);

        $response = $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('nazorat.txt', self::TWO_VARIANT_TEXT)],
        ]);

        $import = ExamImport::query()->firstOrFail();
        $response->assertRedirect(route('profile.exams.import.show', [$exam, $import]));

        $this->assertSame('text', $import->parser);
        $variants = $import->variants();
        $this->assertCount(2, $variants);
        $this->assertSame([1, 2], array_column($variants, 'number'));
        $this->assertCount(3, $variants[0]['questions']);
        $this->assertCount(3, $variants[1]['questions']);

        $first = $variants[0]['questions'][0];
        $this->assertStringContainsString('2 + 2 nechaga teng?', $first['body']);
        $this->assertStringNotContainsString('(B', $first['body'], 'Ball belgisi savol matnidan olib tashlanadi');
        $this->assertSame('B', $first['level']);
        $this->assertEquals(2.0, $first['source_points']);
        $this->assertSame(2, $first['points']);
        $this->assertSame('B', $first['correct_label']);
        $this->assertSame('key', $first['correct_source']);

        // Bir qatordagi "A) 2 B) 4 C) 8 D) 16" variantlari.
        $second = $variants[0]['questions'][1];
        $this->assertSame(['2', '4', '8', '16'], array_column($second['options'], 'body'));

        // Savol ichidagi "1. Yer yumaloq." alohida savol emas.
        $third = $variants[0]['questions'][2];
        $this->assertStringContainsString('Yer yumaloq', $third['body']);
        $this->assertSame('A', $third['correct_label']);

        $this->assertSame('C', $variants[1]['questions'][2]['correct_label']);

        $this->actingAs($teacher)
            ->get(route('profile.exams.import.show', [$exam, $import]))
            ->assertOk()
            ->assertSee('2 + 2 nechaga teng?')
            ->assertSee('1-variant')
            ->assertSee('Javob kalitdan');

        $form = $this->formFromImport($import->fresh(), points: 5);
        $this->actingAs($teacher)
            ->put(route('profile.exams.import.update', [$exam, $import]), $form + [
                'action' => 'save',
                'update_plan' => '1',
                'passing_points' => 5,
                'shuffle_questions' => '1',
                'shuffle_options' => '1',
            ])
            ->assertRedirect(route('profile.exams.questions.index', $exam))
            ->assertSessionHas('success');

        $exam->refresh();
        $this->assertSame(6, $exam->questions()->count());
        $this->assertSame([1, 2], $exam->variantNumbers());
        $this->assertSame(3, (int) $exam->required_questions);
        $this->assertSame(15, (int) $exam->total_points);
        $this->assertTrue($exam->is_active, 'Har bir variant to‘liq bo‘lgani uchun imtihon faol');
        $this->assertSame(ExamImport::STATUS_SAVED, $import->fresh()->status);

        $question = $exam->questions()->where('variant', 2)->orderBy('sort_order')->firstOrFail();
        $this->assertSame('B', $question->options()->where('is_correct', true)->value('label'));
    }

    public function test_save_is_blocked_until_every_question_has_correct_answer_but_edits_are_kept(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);
        $text = "1. Poytaxt?\nA) Toshkent\nB) Samarqand\nC) Buxoro\nD) Xiva\n2. Daryo?\nA) Amudaryo\nB) Nil\nC) Volga\nD) Dunay\n";

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('test.txt', $text)],
        ]);
        $import = ExamImport::query()->firstOrFail();
        $this->assertNull($import->variants()[0]['questions'][0]['correct_label']);

        $form = $this->formFromImport($import);
        $key = $import->variants()[0]['questions'][0]['key'];
        $form['questions'][$key]['correct'] = 'A';
        $form['questions'][$key]['body'] = 'O‘zbekiston poytaxti? <script>alert(1)</script><b>muhim</b>';

        $this->actingAs($teacher)
            ->from(route('profile.exams.import.show', [$exam, $import]))
            ->put(route('profile.exams.import.update', [$exam, $import]), $form + ['action' => 'save', 'update_plan' => '1'])
            ->assertRedirect(route('profile.exams.import.show', [$exam, $import]))
            ->assertSessionHasErrors('questions');

        $this->assertSame(0, $exam->questions()->count());
        $saved = $import->fresh()->variants()[0]['questions'][0];
        $this->assertSame('A', $saved['correct_label'], 'Tahrir qoralamada saqlanib qoladi');
        $this->assertStringContainsString('<b>muhim</b>', $saved['body']);
        $this->assertStringNotContainsString('<script', $saved['body']);
    }

    public function test_form_can_be_sent_as_single_json_field_to_avoid_max_input_vars(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Savol?\nA) bir\nB) ikki\nC) uch\nD) to'rt\n")],
        ]);
        $import = ExamImport::query()->firstOrFail();
        $form = $this->formFromImport($import, points: 10);
        $key = array_key_first($form['questions']);
        $form['questions'][$key]['correct'] = 'C';

        $this->actingAs($teacher)
            ->put(route('profile.exams.import.update', [$exam, $import]), [
                'form_json' => json_encode(['questions' => $form['questions']]),
                'action' => 'save',
                'update_plan' => '1',
            ])
            ->assertRedirect(route('profile.exams.questions.index', $exam));

        $question = $exam->questions()->firstOrFail();
        $this->assertSame(10, (int) $question->points);
        $this->assertSame('C', $question->options()->where('is_correct', true)->value('label'));
    }

    public function test_upload_rejects_unsupported_or_disguised_files(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);
        $url = route('profile.exams.import.store', $exam);

        $this->actingAs($teacher)->post($url, ['files' => [UploadedFile::fake()->createWithContent('virus.exe', 'MZ binary')]])
            ->assertSessionHasErrors('files.0');

        $this->actingAs($teacher)->post($url, ['files' => [UploadedFile::fake()->createWithContent('page.html', '<html><script>x</script></html>')]])
            ->assertSessionHasErrors('files.0');

        // Matnli fayl .pdf deb nomlangan.
        $this->actingAs($teacher)->post($url, ['files' => [UploadedFile::fake()->createWithContent('fake.pdf', 'just text pretending to be pdf')]])
            ->assertSessionHasErrors('files.0');

        // Hajm cheklovi.
        config(['exam_import.max_kb' => 1]);
        $this->actingAs($teacher)->post($url, ['files' => [UploadedFile::fake()->createWithContent('big.txt', str_repeat('a', 4096))]])
            ->assertSessionHasErrors('files.0');

        $this->assertSame(0, ExamImport::query()->count());
    }

    public function test_other_teacher_cannot_open_or_save_someone_elses_import(): void
    {
        $owner = $this->user(User::ROLE_TEACHER);
        $other = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($owner);

        $this->actingAs($owner)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Savol?\nA) a\nB) b\nC) c\nD) d\n")],
        ]);
        $import = ExamImport::query()->firstOrFail();

        $this->actingAs($other)->get(route('profile.exams.import.show', [$exam, $import]))->assertForbidden();
        $this->actingAs($other)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Savol?\nA) a\nB) b\n")],
        ])->assertForbidden();

        // Import boshqa imtihonga tegishli bo'lsa — 404.
        $otherExam = $this->exam($owner);
        $this->actingAs($owner)->get(route('profile.exams.import.show', [$otherExam, $import]))->assertNotFound();
    }

    public function test_docx_numbering_table_formula_and_bold_marked_answer_are_recognized(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);

        $numbering = '<?xml version="1.0" encoding="UTF-8"?><w:numbering xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:abstractNum w:abstractNumId="0"><w:lvl w:ilvl="0"><w:start w:val="1"/><w:numFmt w:val="decimal"/><w:lvlText w:val="%1."/></w:lvl>'
            .'<w:lvl w:ilvl="1"><w:start w:val="1"/><w:numFmt w:val="upperLetter"/><w:lvlText w:val="%2)"/></w:lvl></w:abstractNum>'
            .'<w:num w:numId="1"><w:abstractNumId w:val="0"/></w:num></w:numbering>';

        $table = '<w:tbl><w:tr><w:tc><w:p><w:r><w:t>1</w:t></w:r></w:p></w:tc><w:tc><w:p><w:r><w:t>Nutq madaniyati</w:t></w:r></w:p></w:tc></w:tr>'
            .'<w:tr><w:tc><w:p><w:r><w:t>2</w:t></w:r></w:p></w:tc><w:tc><w:p><w:r><w:t>Nutq odobi</w:t></w:r></w:p></w:tc></w:tr></w:tbl>';

        $formula = '<w:p><w:pPr><w:numPr><w:ilvl w:val="0"/><w:numId w:val="1"/></w:numPr></w:pPr><w:r><w:t xml:space="preserve">Hisoblang: </w:t></w:r>'
            .'<m:oMath><m:sSup><m:e><m:r><m:t>x</m:t></m:r></m:e><m:sup><m:r><m:t>2</m:t></m:r></m:sup></m:sSup><m:r><m:t>+</m:t></m:r>'
            .'<m:f><m:num><m:r><m:t>1</m:t></m:r></m:num><m:den><m:r><m:t>2</m:t></m:r></m:den></m:f></m:oMath></w:p>';

        $docx = $this->makeDocx([
            $this->docxParagraph('Hukmlarni baholang.', false, [1, 0]),
            $table,
            $this->docxParagraph('1 – to‘g‘ri', false, [1, 1]),
            $this->docxParagraph('2 – to‘g‘ri', true, [1, 1]),
            $this->docxParagraph('hech biri', false, [1, 1]),
            $this->docxParagraph('ikkalasi noto‘g‘ri', false, [1, 1]),
            $formula,
            $this->docxParagraph('1', false, [1, 1]),
            $this->docxParagraph('2', false, [1, 1]),
            $this->docxParagraph('3', false, [1, 1]),
            $this->docxParagraph('4', false, [1, 1]),
        ], $numbering);

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('test.docx', $docx)],
        ])->assertSessionHasNoErrors();

        $questions = ExamImport::query()->firstOrFail()->variants()[0]['questions'];
        $this->assertCount(2, $questions);

        $this->assertStringContainsString('<table>', $questions[0]['body']);
        $this->assertStringContainsString('Nutq odobi', $questions[0]['body']);
        $this->assertCount(4, $questions[0]['options']);
        $this->assertSame('B', $questions[0]['correct_label'], 'Faqat B qalin — belgilangan javob');
        $this->assertSame('marked', $questions[0]['correct_source']);

        $this->assertStringContainsString('x<sup>2</sup>', $questions[1]['body']);
        $this->assertStringContainsString('1/2', $questions[1]['body']);
        $this->assertNull($questions[1]['correct_label']);
    }

    public function test_pdf_text_tables_italic_are_extracted_and_watermark_and_encryption_handled(): void
    {
        $lines = [
            ['1. (Q – 2,4). Hukmlarni aniqlang.', 72, 780],
            ['1', 80, 760], ['Birinchi hukm', 110, 760],
            ['2', 80, 740], ['Ikkinchi hukm', 110, 740],
            ['A) 1–to‘g‘ri', 72, 715],
            ['B) 2–to‘g‘ri', 72, 700],
            ['C) ikkalasi', 72, 685],
            ['D) hech biri', 72, 670],
            ['2. Matnni o‘qing.', 72, 640],
            ['Kursiv parcha matni', 72, 625, 'F2'],
            ['A) bir B) ikki C) uch D) to‘rt', 72, 605],
        ];
        // 2 ustunli jadval chegaralari: vertikal (x=75, 100, 400) va gorizontal chiziqlar.
        $rects = [
            [75, 734, 0.5, 40], [100, 734, 0.5, 40], [400, 734, 0.5, 40],
            [75, 774, 325, 0.5], [75, 754, 325, 0.5], [75, 734, 325, 0.5],
        ];

        foreach ([false, true] as $encrypt) {
            $pdf = $this->makePdf($lines, $rects, $encrypt, '1000007299267 eMaktab');
            $document = (new PdfExtractor())->extract($pdf, 'test.pdf');

            $this->assertTrue($document->hasUsableText(), $encrypt ? 'Shifrlangan PDF ochildi' : 'Oddiy PDF');
            $this->assertStringNotContainsString('eMaktab', $document->plainText(), 'Diagonal suv belgisi olib tashlanadi');

            $result = (new TextQuestionParser())->parse($document);
            $questions = $result['variants'][0]['questions'];
            $this->assertCount(2, $questions);
            $this->assertEquals(2.4, $questions[0]['source_points']);
            $this->assertSame('table', $questions[0]['body_parts'][1]['type']);
            $this->assertStringContainsString('<td>Birinchi hukm</td>', $questions[0]['body_parts'][1]['rich']);
            $this->assertCount(4, $questions[0]['options']);
            $this->assertStringContainsString('<i>Kursiv parcha matni</i>', $questions[1]['body_parts'][1]['rich']);
            $this->assertSame(['bir', 'ikki', 'uch', 'to‘rt'], array_column($questions[1]['options'], 'plain'));
        }
    }

    public function test_clean_text_keeps_original_wording_and_ai_only_suggests_answers(): void
    {
        config(['exam_import.ai.gemini_key' => 'test-key', 'exam_import.ai.gemini_model' => 'gemini-test', 'exam_import.ai.gemini_fallback_model' => '']);
        $teacher = $this->user(User::ROLE_TEACHER, ['email' => 'ustoz.maxfiy@example.com', 'name' => 'Maxfiy Ustoz']);
        $exam = $this->exam($teacher);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => json_encode(['answers' => [['id' => '0:0', 'label' => 'B', 'confidence' => 0.9]]])]]]]],
            ]),
        ]);

        $text = "1. 2 ning kvadrati nechaga teng?\nA) 1\nB) 4\nC) 9\nD) 16\nMuallif: test@example.com, tel +998 90 123 45 67, ID 1000007299267\n";
        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'use_ai' => '1',
            'files' => [UploadedFile::fake()->createWithContent('t.txt', $text)],
        ])->assertSessionHasNoErrors();

        $import = ExamImport::query()->firstOrFail();
        $this->assertSame('text_ai', $import->parser);
        $question = $import->variants()[0]['questions'][0];
        $this->assertSame('2 ning kvadrati nechaga teng?', $question['body'], 'Savol matni fayldagidek, AI o‘zgartirmaydi');
        $this->assertSame('B', $question['suggested_label']);
        $this->assertNull($question['correct_label'], 'AI taklifi avtomatik to‘g‘ri javob bo‘lmaydi');

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            $body = json_encode($request->data(), JSON_UNESCAPED_UNICODE);

            return $request->hasHeader('x-goog-api-key', 'test-key')
                && str_contains($body, '2 ning kvadrati')
                && ! str_contains($body, 'test@example.com')
                && ! str_contains($body, '1000007299267')
                && ! str_contains($body, '123 45 67')
                && ! str_contains($body, 'ustoz.maxfiy@example.com')
                && ! str_contains($body, 'Maxfiy Ustoz');
        });

        $this->actingAs($teacher)->get(route('profile.exams.import.show', [$exam, $import]))
            ->assertOk()
            ->assertSee('AI taklifi');
    }

    public function test_messy_document_is_extracted_by_ai_with_tables_and_sanitized_html(): void
    {
        config(['exam_import.ai.gemini_key' => 'test-key', 'exam_import.ai.gemini_model' => 'gemini-test', 'exam_import.ai.gemini_fallback_model' => '']);
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);

        $extraction = [
            'title' => 'Matematika',
            'variants' => [[
                'number' => null,
                'questions' => [[
                    'number' => 1,
                    'type' => 'multiple_choice',
                    'body' => 'Jadvalni ko‘ring: <table><tr><td>x</td><td>x<sup>2</sup></td></tr></table><script>bad()</script>',
                    'options' => [['label' => 'A', 'body' => '1'], ['label' => 'B', 'body' => '4'], ['label' => 'C', 'body' => '9'], ['label' => 'D', 'body' => '16']],
                    'correct_label' => null,
                    'suggested_label' => null,
                    'points' => 3,
                    'level' => 'Q',
                    'image_ref' => null,
                ]],
            ]],
            'answer_key' => [['variant' => null, 'question' => 1, 'label' => 'B']],
        ];

        Http::fake(function ($request) use ($extraction) {
            $isSuggestion = str_contains(json_encode($request->data()), 'experienced teacher');
            $payload = $isSuggestion ? ['answers' => [['id' => '0:0', 'label' => 'C', 'confidence' => 0.8]]] : $extraction;

            return Http::response(['candidates' => [['content' => ['parts' => [['text' => json_encode($payload)]]]]]]);
        });

        // Variantlar harflarsiz — oddiy parser ajrata olmaydi.
        $text = "Jadvalni ko'ring va x² ni toping\nx | x²\nbir — to'rt — to'qqiz — o'n olti\n";
        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'use_ai' => '1',
            'files' => [UploadedFile::fake()->createWithContent('t.txt', $text)],
        ])->assertSessionHasNoErrors();

        $import = ExamImport::query()->firstOrFail();
        $this->assertSame('ai', $import->parser);
        $question = $import->variants()[0]['questions'][0];
        $this->assertStringContainsString('<table>', $question['body']);
        $this->assertStringContainsString('<sup>2</sup>', $question['body']);
        $this->assertStringNotContainsString('<script', $question['body']);
        $this->assertSame('B', $question['correct_label'], 'Fayldagi kalit (AI topgan) qo‘llanadi');
        $this->assertSame('key', $question['correct_source']);
        $this->assertSame('C', $question['suggested_label']);
        $this->assertSame(3, $question['points']);
    }

    public function test_unchecked_ai_option_skips_ai_calls(): void
    {
        config(['exam_import.ai.gemini_key' => 'test-key']);
        Http::fake();
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Savol?
A) a
B) b
C) c
D) d
")],
        ]);

        Http::assertNothingSent();
        $this->assertSame('text', ExamImport::query()->firstOrFail()->parser);
    }

    public function test_ai_failure_falls_back_to_text_parser(): void
    {
        config(['exam_import.ai.gemini_key' => 'test-key', 'exam_import.ai.gemini_fallback_model' => '']);
        Http::fake(['*' => Http::response(['error' => 'quota'], 429)]);

        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'use_ai' => '1',
            'files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Savol?\nA) a\nB) b\nC) c\nD) d\n")],
        ]);

        $import = ExamImport::query()->firstOrFail();
        $this->assertSame('text_ai', $import->parser);
        $this->assertSame(1, $import->questionCount());
        $this->assertTrue(collect($import->warnings)->contains(fn ($w) => str_contains($w, 'AI javob takliflarini bera olmadi')));

        // Parser ajrata olmagan hujjat + AI ishlamadi: oddiy tahlil natijasi va ogohlantirish.
        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'use_ai' => '1',
            'files' => [UploadedFile::fake()->createWithContent('m.txt', "1. Ochiq savol: fikringizni yozing.
")],
        ]);
        $second = ExamImport::query()->latest('id')->firstOrFail();
        $this->assertSame('text', $second->parser);
        $this->assertSame('text', $second->variants()[0]['questions'][0]['type']);
        $this->assertTrue(collect($second->warnings)->contains(fn ($w) => str_contains($w, 'AI tahlili ishlamadi')));
    }

    public function test_image_without_ai_gives_clear_message(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->image('skan.png', 40, 40)],
        ]);

        $import = ExamImport::query()->firstOrFail();
        $this->assertSame(0, $import->questionCount());
        $this->assertTrue(collect($import->warnings)->contains(fn ($w) => str_contains($w, 'AI (Gemini) sozlanmagan')));
    }

    public function test_multiple_files_become_separate_variants_and_duplicates_are_flagged(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);
        $same = "1. Poytaxt qaysi shahar?\nA) Toshkent\nB) Samarqand\nC) Buxoro\nD) Xiva\n";

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [
                UploadedFile::fake()->createWithContent('3-variant.txt', $same."2. Poytaxt qaysi shahar?\nA) Toshkent\nB) Samarqand\nC) Buxoro\nD) Xiva\n"),
                UploadedFile::fake()->createWithContent('7-variant.txt', $same),
            ],
        ]);

        $variants = ExamImport::query()->firstOrFail()->variants();
        $this->assertSame([3, 7], array_column($variants, 'number'));
        $this->assertNull($variants[0]['questions'][0]['duplicate_of']);
        $this->assertSame($variants[0]['questions'][0]['key'], $variants[0]['questions'][1]['duplicate_of']);
        // Turli variantlarda bir xil savol — takror emas.
        $this->assertNull($variants[1]['questions'][0]['duplicate_of']);
    }

    public function test_admin_flow_upload_preview_and_save(): void
    {
        $admin = $this->user(User::ROLE_ADMIN);
        $exam = $this->exam($admin);

        $this->actingAs($admin)->get(route('admin.exams.import.create', $exam))->assertOk()->assertSee('Fayldan savollarni import qilish');

        $this->actingAs($admin)->post(route('admin.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Savol?\nA) a\nB) b\nC) c\nD) d\n*\nJavoblar: 1-D\n")],
        ]);
        $import = ExamImport::query()->firstOrFail();

        $this->actingAs($admin)->get(route('admin.exams.import.show', [$exam, $import]))->assertOk()->assertSee('Imtihonga saqlash');

        $this->actingAs($admin)->put(route('admin.exams.import.update', [$exam, $import]), $this->formFromImport($import) + ['action' => 'save', 'update_plan' => '1'])
            ->assertRedirect(route('admin.exams.questions.index', $exam));

        $this->assertSame('D', $exam->questions()->firstOrFail()->options()->where('is_correct', true)->value('label'));
        $this->actingAs($admin)->get(route('admin.exams.questions.index', $exam))->assertOk()->assertSee('Fayldan import');
    }

    public function test_creating_exam_with_file_opens_import_preview(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);

        $response = $this->actingAs($teacher)->post(route('profile.exams.store'), [
            'title' => 'Yangi CHSB',
            'duration_minutes' => 40,
            'required_questions' => 10,
            'total_points' => 40,
            'passing_points' => 20,
            'allowed_grades' => ['9-A'],
            'shuffle_questions' => '0',
            'shuffle_options' => '1',
            'import_files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Savol?\nA) a\nB) b\nC) c\nD) d\n")],
        ]);

        $exam = Exam::query()->where('title', 'Yangi CHSB')->firstOrFail();
        $import = ExamImport::query()->firstOrFail();
        $response->assertRedirect(route('profile.exams.import.show', [$exam, $import]));
        $this->assertFalse($exam->shuffle_questions);
        $this->assertTrue($exam->shuffle_options);
    }

    public function test_draft_image_is_served_only_to_owner_and_published_on_save(): void
    {
        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = $this->exam($teacher);

        $this->actingAs($teacher)->post(route('profile.exams.import.store', $exam), [
            'files' => [UploadedFile::fake()->createWithContent('t.txt', "1. Rasmga qarang?\nA) a\nB) b\nC) c\nD) d\n")],
        ]);
        $import = ExamImport::query()->firstOrFail();
        $form = $this->formFromImport($import);
        $key = array_key_first($form['questions']);
        $form['questions'][$key]['correct'] = 'B';

        $this->actingAs($teacher)->put(route('profile.exams.import.update', [$exam, $import]), $form + [
            'action' => 'draft',
            'question_images' => [$key => UploadedFile::fake()->image('chizma.png', 60, 40)],
        ])->assertSessionHas('success');

        $draftImage = $import->fresh()->variants()[0]['questions'][0]['image'];
        $this->assertNotNull($draftImage);
        Storage::disk('local')->assertExists($draftImage);

        $this->actingAs($teacher)->get(route('profile.exams.import.image', [$exam, $import, $key]))->assertOk();
        $this->actingAs($this->user(User::ROLE_TEACHER))->get(route('profile.exams.import.image', [$exam, $import, $key]))->assertForbidden();

        $saveResponse = $this->actingAs($teacher)->put(route('profile.exams.import.update', [$exam, $import]), $form + ['action' => 'save', 'update_plan' => '1']);
        $saveResponse->assertRedirect(route('profile.exams.questions.index', $exam));

        $question = $exam->questions()->firstOrFail();
        $this->assertNotNull($question->image_path);
        Storage::disk('public')->assertExists($question->image_path);
        Storage::disk('local')->assertMissing($draftImage);
    }

    /**
     * Preview formasini qoralama payload'idan yig'adi (barcha savollar belgilangan, to'g'ri javob — fayldagi yoki A).
     *
     * @return array<string, mixed>
     */
    private function formFromImport(ExamImport $import, ?int $points = null): array
    {
        $questions = [];
        foreach ($import->variants() as $variant) {
            foreach ($variant['questions'] as $question) {
                $options = [];
                foreach ($question['options'] as $option) {
                    $options[$option['label']] = $option['body'];
                }
                $questions[$question['key']] = [
                    'include' => '1',
                    'type' => $question['type'],
                    'body' => $question['body'],
                    'points' => $points ?? $question['points'],
                    'options' => $options,
                    'correct' => $question['correct_label'],
                ];
            }
        }

        return ['questions' => $questions];
    }

    private function user(string $role, array $overrides = []): User
    {
        $roleModel = Role::query()->firstOrCreate(
            ['name' => $role],
            ['label' => User::ROLES[$role] ?? $role, 'level' => User::ROLE_HIERARCHY[$role] ?? 1, 'is_system' => true]
        );

        return User::factory()->create(array_merge([
            'role_id' => $roleModel->id,
            'grade' => $role === User::ROLE_USER ? '9-A' : null,
        ], $overrides));
    }

    private function exam(User $owner, array $overrides = []): Exam
    {
        return Exam::query()->create(array_merge([
            'title' => 'CHSB '.uniqid(),
            'duration_minutes' => 45,
            'required_questions' => 15,
            'total_points' => 40,
            'passing_points' => 20,
            'allowed_grades' => [],
            'is_active' => false,
            'created_by' => $owner->id,
        ], $overrides));
    }
}
