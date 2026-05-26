<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'published_date')) {
                $table->string('published_date')->nullable()->after('genre');
            }
            if (!Schema::hasColumn('books', 'language')) {
                $table->string('language')->nullable()->after('published_date');
            }
            if (!Schema::hasColumn('books', 'ratings_count')) {
                $table->integer('ratings_count')->default(0)->after('language');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('books', 'published_date') ? 'published_date' : null,
                Schema::hasColumn('books', 'language') ? 'language' : null,
                Schema::hasColumn('books', 'ratings_count') ? 'ratings_count' : null,
            ]));
        });
    }
};
