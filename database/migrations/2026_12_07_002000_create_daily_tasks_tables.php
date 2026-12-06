<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('daily_tasks')) {
            Schema::create('daily_tasks', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->text('description')->nullable();
                $table->string('category', 32)->default('homework');
                $table->string('task_type', 32)->default('custom');
                $table->string('target_type', 32)->nullable();
                $table->unsignedBigInteger('target_id')->nullable();
                $table->string('target_slug', 160)->nullable();
                $table->string('target_url', 500)->nullable();
                $table->unsignedSmallInteger('target_count')->default(1);
                $table->string('target_unit', 32)->default('qism');
                $table->unsignedSmallInteger('duration_minutes')->nullable();
                $table->unsignedInteger('reward_points')->default(20);
                $table->string('reward_prize', 255)->nullable();
                $table->string('schedule_type', 24)->default('daily');
                $table->date('task_date')->nullable();
                $table->date('starts_at')->nullable();
                $table->date('ends_at')->nullable();
                $table->json('weekdays_json')->nullable();
                $table->json('allowed_grades')->nullable();
                $table->string('icon', 64)->default('fa-solid fa-star');
                $table->string('accent_color', 24)->default('#f59e0b');
                $table->boolean('requires_proof')->default(false);
                $table->boolean('is_active')->default(true);
                $table->unsignedSmallInteger('sort_order')->default(0);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();

                $table->index(['is_active', 'schedule_type']);
                $table->index('task_date');
                $table->index(['starts_at', 'ends_at']);
            });
        }

        if (! Schema::hasTable('daily_task_progress')) {
            Schema::create('daily_task_progress', function (Blueprint $table) {
                $table->id();
                $table->foreignId('daily_task_id')->constrained('daily_tasks')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->date('task_date');
                $table->unsignedInteger('current_count')->default(0);
                $table->unsignedInteger('target_count')->default(1);
                $table->unsignedInteger('elapsed_seconds')->default(0);
                $table->string('status', 20)->default('in_progress');
                $table->text('proof_note')->nullable();
                $table->unsignedInteger('reward_points_earned')->default(0);
                $table->timestamp('started_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamp('claimed_at')->nullable();
                $table->timestamps();

                $table->unique(['daily_task_id', 'user_id', 'task_date'], 'dtp_task_user_date_unique');
                $table->index(['user_id', 'task_date']);
                $table->index(['user_id', 'status']);
            });
        }

        if (! Schema::hasTable('daily_task_user_stats')) {
            Schema::create('daily_task_user_stats', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->unsignedInteger('total_stars')->default(0);
                $table->unsignedInteger('weekly_stars')->default(0);
                $table->unsignedSmallInteger('current_streak')->default(0);
                $table->unsignedSmallInteger('longest_streak')->default(0);
                $table->unsignedInteger('tasks_completed_count')->default(0);
                $table->date('last_completed_date')->nullable();
                $table->timestamps();

                $table->index('total_stars');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_task_user_stats');
        Schema::dropIfExists('daily_task_progress');
        Schema::dropIfExists('daily_tasks');
    }
};
