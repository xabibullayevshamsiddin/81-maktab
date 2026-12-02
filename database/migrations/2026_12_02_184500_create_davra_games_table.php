<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('davra_games')) {
            return;
        }

        Schema::create('davra_games', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('davra_id')->unique();
            $table->string('slug', 190)->unique();
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->string('template', 64)->default('quiz')->index();
            $table->string('template_name', 120)->nullable();
            $table->string('category_slug', 80)->nullable()->index();
            $table->string('category_name', 120)->nullable();
            $table->string('category_icon', 32)->nullable();
            $table->string('category_color', 32)->nullable();
            $table->string('cover_url', 500)->nullable();
            $table->string('embed_url', 500)->nullable();
            $table->string('site_url', 500)->nullable();
            $table->string('author_name', 120)->nullable();
            $table->unsignedInteger('item_count')->default(0);
            $table->unsignedInteger('plays_count')->default(0)->index();
            $table->string('status', 32)->default('approved')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('davra_games');
    }
};
