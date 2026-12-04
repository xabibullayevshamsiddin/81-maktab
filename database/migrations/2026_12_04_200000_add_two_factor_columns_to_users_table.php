<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'two_factor_enabled')) {
                $table->boolean('two_factor_enabled')->default(false)->after('telegram_chat_id');
            }
            if (! Schema::hasColumn('users', 'two_factor_method')) {
                // telegram | email
                $table->string('two_factor_method', 16)->nullable()->after('two_factor_enabled');
            }
            if (! Schema::hasColumn('users', 'two_factor_enabled_at')) {
                $table->timestamp('two_factor_enabled_at')->nullable()->after('two_factor_method');
            }
            if (! Schema::hasColumn('users', 'two_factor_trust_token')) {
                // "Ishonchli qurilmalar" imzosi uchun; yangilansa — barcha eslab qolingan qurilmalar bekor bo'ladi.
                $table->string('two_factor_trust_token', 64)->nullable()->after('two_factor_enabled_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            foreach (['two_factor_trust_token', 'two_factor_enabled_at', 'two_factor_method', 'two_factor_enabled'] as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
