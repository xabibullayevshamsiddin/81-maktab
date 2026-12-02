<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fayldan savol importi qoralamalari: fayl tahlil qilingach natija shu yerda saqlanadi,
 * o'qituvchi preview sahifasida tahrirlab, keyin imtihonga joylaydi.
 * Asl fayl saqlanmaydi — faqat ajratilgan savollar (JSON).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_imports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source_name', 255);
            $table->string('source_type', 16);
            $table->unsignedInteger('source_size')->default(0);
            $table->string('source_hash', 64)->nullable();
            $table->string('status', 16)->default('draft');
            $table->string('parser', 32)->default('text');
            $table->longText('payload');
            $table->json('warnings')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('saved_at')->nullable();
            $table->timestamps();

            $table->index(['exam_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_imports');
    }
};
