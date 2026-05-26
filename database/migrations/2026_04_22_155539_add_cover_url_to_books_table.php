<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'cover_url')) {
                $table->string('cover_url')->nullable()->after('isbn');
            }
            if (!Schema::hasColumn('books', 'emotion')) {
                $table->string('emotion')->nullable()->after('genre');
            }
            if (!Schema::hasColumn('books', 'description')) {
                $table->text('description')->nullable()->after('emotion');
            }
            if (!Schema::hasColumn('books', 'source')) {
                $table->string('source')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            foreach (['cover_url', 'emotion', 'description', 'source'] as $col) {
                if (Schema::hasColumn('books', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
