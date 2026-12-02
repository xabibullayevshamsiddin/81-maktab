<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donation_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('rank', 24);
            $table->string('duration', 24);
            $table->unsignedInteger('duration_days');
            $table->unsignedInteger('amount');
            $table->json('destination');
            $table->string('status', 24)->default('pending');
            // Unique while pending; set to null on review. Also protects concurrent submissions.
            $table->unsignedBigInteger('pending_user_id')->nullable()->unique();
            $table->string('receipt_hash', 64)->unique();
            $table->longText('receipt_content');
            $table->string('receipt_mime', 64);
            $table->unsignedInteger('receipt_size');
            $table->boolean('ai_consent')->default(false);
            $table->timestamp('ai_consented_at')->nullable();
            $table->string('ai_status', 24)->default('not_requested');
            $table->uuid('ai_attempt_id')->nullable();
            $table->timestamp('ai_started_at')->nullable();
            $table->timestamp('ai_analyzed_at')->nullable();
            $table->text('ai_result')->nullable();
            $table->string('ai_reference_hash', 64)->nullable()->index();
            $table->unsignedTinyInteger('risk_score')->nullable();
            $table->text('risk_reasons')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->text('verified_reference')->nullable();
            $table->string('verified_reference_hash', 64)->nullable()->unique();
            $table->unsignedBigInteger('donation_id')->nullable()->unique();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_requests');
    }
};
