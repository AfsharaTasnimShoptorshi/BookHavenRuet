<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'google_cover_url'))
                $table->string('google_cover_url', 500)->nullable()->after('cover_url');
            if (!Schema::hasColumn('books', 'olid'))
                $table->string('olid')->nullable()->after('google_cover_url');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['google_cover_url', 'olid']);
        });
    }
};
