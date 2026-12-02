<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Imtihon variantlari (masalan, CHSB 1–7-variantlar) va aralashtirish sozlamalari.
 *
 * - questions.variant: null = barcha variantlar uchun umumiy savol, 1..N = shu variantga tegishli.
 * - results.variant: o'quvchiga tushgan variant raqami.
 * - results.option_order_json: {question_id: [option_id, ...]} — o'quvchiga ko'rsatilgan javoblar tartibi.
 *   Baholash option_id bo'yicha ishlaydi, shuning uchun aralashtirish baholashga ta'sir qilmaydi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exams', function (Blueprint $table) {
            if (! Schema::hasColumn('exams', 'shuffle_questions')) {
                $table->boolean('shuffle_questions')->default(true)->after('security_enabled');
            }
            if (! Schema::hasColumn('exams', 'shuffle_options')) {
                $table->boolean('shuffle_options')->default(true)->after('shuffle_questions');
            }
        });

        Schema::table('questions', function (Blueprint $table) {
            if (! Schema::hasColumn('questions', 'variant')) {
                $table->unsignedSmallInteger('variant')->nullable()->after('exam_id');
                $table->index(['exam_id', 'variant']);
            }
        });

        Schema::table('results', function (Blueprint $table) {
            if (! Schema::hasColumn('results', 'variant')) {
                $table->unsignedSmallInteger('variant')->nullable()->after('user_grade');
            }
            if (! Schema::hasColumn('results', 'option_order_json')) {
                $table->json('option_order_json')->nullable()->after('question_order_json');
            }
        });
    }

    public function down(): void
    {
        Schema::table('results', function (Blueprint $table) {
            if (Schema::hasColumn('results', 'option_order_json')) {
                $table->dropColumn('option_order_json');
            }
            if (Schema::hasColumn('results', 'variant')) {
                $table->dropColumn('variant');
            }
        });

        Schema::table('questions', function (Blueprint $table) {
            if (Schema::hasColumn('questions', 'variant')) {
                $table->dropIndex(['exam_id', 'variant']);
                $table->dropColumn('variant');
            }
        });

        Schema::table('exams', function (Blueprint $table) {
            foreach (['shuffle_options', 'shuffle_questions'] as $column) {
                if (Schema::hasColumn('exams', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
