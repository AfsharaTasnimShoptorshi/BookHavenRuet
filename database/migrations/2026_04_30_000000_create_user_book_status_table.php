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
        Schema::create('user_book_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['read', 'reading', 'want_to_read'])->default('want_to_read');
            $table->timestamp('read_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            // Ensure unique combination
            $table->unique(['user_id', 'book_id']);

            // Indexes for faster queries
            $table->index(['user_id', 'status']);
            $table->index(['book_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_book_status');
    }
};
