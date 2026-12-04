<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('telegram_channel_posts')) {
            Schema::create('telegram_channel_posts', function (Blueprint $table): void {
                $table->id();
                $table->bigInteger('chat_id');
                $table->unsignedBigInteger('message_id');
                $table->string('media_group_id', 64)->nullable();
                // news | calendar | skip — qaysi turga ajratilgani
                $table->string('kind', 16)->nullable();
                // awaiting_link | imported | skipped | failed
                $table->string('status', 24);
                $table->foreignId('post_id')->nullable()->constrained('posts')->nullOnDelete();
                $table->foreignId('calendar_event_id')->nullable()->constrained('calendar_events')->nullOnDelete();
                $table->text('text')->nullable();
                $table->json('message')->nullable();
                $table->string('error', 500)->nullable();
                $table->timestamp('posted_at')->nullable();
                $table->timestamp('edited_at')->nullable();
                $table->timestamps();

                $table->unique(['chat_id', 'message_id']);
                $table->index(['chat_id', 'media_group_id']);
                $table->index(['status', 'created_at']);
            });
        }

        Schema::table('posts', function (Blueprint $table): void {
            if (! Schema::hasColumn('posts', 'gallery')) {
                $table->json('gallery')->nullable()->after('video_path');
            }
            if (! Schema::hasColumn('posts', 'source_url')) {
                $table->string('source_url', 500)->nullable()->after('gallery');
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('telegram_channel_posts');

        Schema::table('posts', function (Blueprint $table): void {
            foreach (['source_url', 'gallery'] as $column) {
                if (Schema::hasColumn('posts', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
