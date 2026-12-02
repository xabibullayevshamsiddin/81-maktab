<?php

/*
|--------------------------------------------------------------------------
| Fayldan imtihon savollarini import qilish
|--------------------------------------------------------------------------
| Sof PHP: tashqi dasturlar (pdftotext, tesseract) talab qilinmaydi — shared hosting uchun.
| AI kalitlari mavjud AI integratsiyasidan olinadi (GEMINI_API_KEY / GROQ_API_KEY yoki
| admin "Sozlamalar"dagi gemini_api_key / groq_api_key).
*/

return [
    // Bitta faylning maksimal hajmi (KB) va bir yuklashdagi fayllar soni.
    'max_kb' => (int) env('EXAM_IMPORT_MAX_KB', 15360),
    'max_files' => (int) env('EXAM_IMPORT_MAX_FILES', 10),

    // Qo'llab-quvvatlanadigan kengaytmalar va ular uchun ruxsat etilgan MIME turlari (finfo bo'yicha).
    'types' => [
        'pdf' => ['application/pdf', 'application/x-pdf'],
        'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
        'txt' => ['text/plain', 'text/x-c', 'application/octet-stream', 'text/csv'],
        'jpg' => ['image/jpeg'],
        'jpeg' => ['image/jpeg'],
        'png' => ['image/png'],
        'webp' => ['image/webp'],
    ],

    'max_pdf_pages' => (int) env('EXAM_IMPORT_MAX_PDF_PAGES', 80),
    'max_images' => (int) env('EXAM_IMPORT_MAX_IMAGES', 40),
    'max_questions' => (int) env('EXAM_IMPORT_MAX_QUESTIONS', 600),

    // Qoralamalar shuncha kundan keyin tozalanadi (saqlanmagan importlar va ularning rasmlari).
    'draft_ttl_days' => (int) env('EXAM_IMPORT_DRAFT_TTL_DAYS', 7),

    'ai' => [
        'enabled' => (bool) env('EXAM_IMPORT_AI', true),
        'gemini_key' => env('EXAM_IMPORT_GEMINI_KEY', env('GEMINI_API_KEY')),
        'gemini_model' => env('EXAM_IMPORT_GEMINI_MODEL', env('GEMINI_MODEL', 'gemini-3-flash-preview')),
        'gemini_fallback_model' => env('EXAM_IMPORT_GEMINI_FALLBACK_MODEL', 'gemini-flash-latest'),
        'groq_key' => env('EXAM_IMPORT_GROQ_KEY', env('GROQ_API_KEY')),
        'groq_model' => env('EXAM_IMPORT_GROQ_MODEL', env('GROQ_MODEL', 'openai/gpt-oss-120b')),

        // Matni yo'q (skan/rasm) fayllarni Gemini vision orqali o'qish. O'chirilsa faqat matn yuboriladi.
        'vision' => (bool) env('EXAM_IMPORT_AI_VISION', true),
        'vision_max_kb' => (int) env('EXAM_IMPORT_AI_VISION_MAX_KB', 15360),

        // Shared hosting max_execution_time ga sig'ishi uchun: matn bo'laklarga bo'linib parallel yuboriladi.
        'chunk_chars' => (int) env('EXAM_IMPORT_AI_CHUNK_CHARS', 18000),
        'max_chunks' => (int) env('EXAM_IMPORT_AI_MAX_CHUNKS', 8),
        'timeout' => (int) env('EXAM_IMPORT_AI_TIMEOUT', 60),
    ],
];
