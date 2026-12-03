<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guide_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('name_en', 120)->nullable();
            $table->string('name_ru', 120)->nullable();
            $table->string('icon', 60)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('sort_order');
        });

        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_category_id')->nullable()->constrained('guide_categories')->nullOnDelete();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('summary', 500);
            $table->text('body')->nullable();
            // null yoki bo'sh — hamma uchun; aks holda: student, teacher, parent, staff
            $table->json('audiences')->nullable();
            $table->string('video_source', 10)->nullable(); // file | url | null
            $table->string('video_path')->nullable();
            $table->string('video_url', 500)->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->json('chapters')->nullable();
            $table->string('cover_image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('helpful_yes')->default(0);
            $table->unsignedInteger('helpful_no')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_published', 'sort_order']);
        });

        Schema::create('guide_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_id')->constrained('guides')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['guide_id', 'user_id']);
            $table->index('user_id');
        });

        Schema::create('guide_feedback', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guide_id')->constrained('guides')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            // user:{id} yoki guest:{sha1} — bitta qo'llanmaga bitta ovoz
            $table->string('voter_key', 80);
            $table->boolean('helpful');
            $table->timestamps();

            $table->unique(['guide_id', 'voter_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_feedback');
        Schema::dropIfExists('guide_progress');
        Schema::dropIfExists('guides');
        Schema::dropIfExists('guide_categories');
    }
};
