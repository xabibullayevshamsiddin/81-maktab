<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('books');
        Schema::dropIfExists('book_categories');
    }

    public function down(): void
    {
        // Kutubxona bo'limi olib tashlandi.
    }
};
