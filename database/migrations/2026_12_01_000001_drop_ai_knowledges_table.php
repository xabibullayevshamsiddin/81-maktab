<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('ai_knowledges');
    }

    public function down(): void
    {
        // AI ichki bilim bazasi butunlay olib tashlandi; sayt jonli indekslanadi.
    }
};
