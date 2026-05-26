{{--
================================================================
COMPLETE READING TIME FEATURE
================================================================

MATH:
  words_per_page    = 280
  words_per_minute  = 250 (average adult)
  minutes_to_read   = (num_pages × 280) / 250
                    = num_pages × 1.12

EXAMPLES:
  100 pages → 112 min  (~1h 52m)
  200 pages → 224 min  (~3h 44m)
   50 pages →  56 min  (~56m)
   20 pages →  22 min  (~22m)

================================================================
STEP 1 — Migration: add reading_minutes to books table
Run: php artisan make:migration add_reading_minutes_to_books_table
================================================================
--}}

<?php
// database/migrations/xxxx_add_reading_minutes_to_books_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'reading_minutes')) {
                $table->integer('reading_minutes')->nullable()->after('num_pages');
            }
        });

        // Populate reading_minutes for all existing books
        \DB::statement("
            UPDATE books
            SET reading_minutes = ROUND((num_pages * 280) / 250)
            WHERE num_pages > 0
        ");
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn('reading_minutes');
        });
    }
};
