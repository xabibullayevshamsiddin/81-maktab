<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('teacher_chat_messages')) {
            return;
        }

        Schema::create('teacher_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reply_to_id')->nullable()->constrained('teacher_chat_messages')->nullOnDelete();
            $table->text('body')->nullable();
            $table->string('voice_path', 255)->nullable();
            $table->string('voice_mime', 64)->nullable();
            $table->unsignedSmallInteger('voice_duration')->nullable();
            $table->unsignedInteger('voice_size')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teacher_chat_messages');
    }
};
