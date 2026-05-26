<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Only create if doesn't exist
        if (!Schema::hasTable('book_user_ratings')) {
            Schema::create('book_user_ratings', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                $table->foreignId('book_id')->constrained()->onDelete('cascade');
                $table->decimal('rating', 3, 1); // e.g. 4.5
                $table->text('review')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'book_id']);
            });
        } else {
            // Add review column if missing
            Schema::table('book_user_ratings', function (Blueprint $table) {
                if (!Schema::hasColumn('book_user_ratings', 'review')) {
                    $table->text('review')->nullable()->after('rating');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('book_user_ratings');
    }
};
