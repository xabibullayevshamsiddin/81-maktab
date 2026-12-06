<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('admin_audit_logs')) {
            return;
        }

        Schema::create('admin_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name', 160);
            $table->string('actor_role', 40)->index();
            $table->string('category', 40)->index();
            $table->string('action', 120)->index();
            $table->string('severity', 16)->default('info')->index();
            $table->string('summary', 320);
            $table->string('target_type', 80)->nullable()->index();
            $table->unsignedBigInteger('target_id')->nullable()->index();
            $table->string('target_label', 200)->nullable();
            $table->string('method', 10);
            $table->string('url', 500);
            $table->unsignedSmallInteger('status_code')->default(200);
            $table->json('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('device_type', 20)->nullable();
            $table->string('user_agent', 300)->nullable();
            $table->timestamps();

            $table->index(['created_at', 'category']);
            $table->index(['actor_id', 'created_at']);
            $table->index(['severity', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_audit_logs');
    }
};
