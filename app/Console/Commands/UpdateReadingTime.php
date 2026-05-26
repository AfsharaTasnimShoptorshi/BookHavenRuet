<?php
// app/Console/Commands/UpdateReadingTime.php  (CREATE NEW FILE)

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;

class UpdateReadingTime extends Command
{
    protected $signature   = 'books:update-reading-time';
    protected $description = 'Calculate and store reading_minutes for all books with num_pages';

    public function handle()
    {
        $books = Book::where('num_pages', '>', 0)
                     ->whereNull('reading_minutes')
                     ->orWhere(function($q) {
                         $q->where('num_pages', '>', 0)->where('reading_minutes', 0);
                     })
                     ->get();

        $this->info("Updating {$books->count()} books...");

        $bar = $this->output->createProgressBar($books->count());
        $bar->start();

        foreach ($books as $book) {
            // 280 words/page ÷ 250 words/min = 1.12 min/page
            $minutes = round(($book->num_pages * 280) / 250);
            $book->update(['reading_minutes' => $minutes]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        // Also bulk update via SQL for speed
        \DB::statement("
            UPDATE books
            SET reading_minutes = ROUND((num_pages * 280) / 250)
            WHERE num_pages > 0 AND (reading_minutes IS NULL OR reading_minutes = 0)
        ");

        $total = Book::where('reading_minutes', '>', 0)->count();
        $this->info("✅ Done! {$total} books now have reading time.");

        // Show distribution
        $this->info("\n📊 Reading Time Distribution:");
        $this->info("  Under 1 hour:  " . Book::where('reading_minutes', '<', 60)->count() . " books");
        $this->info("  1-2 hours:     " . Book::whereBetween('reading_minutes', [60,120])->count() . " books");
        $this->info("  2-4 hours:     " . Book::whereBetween('reading_minutes', [120,240])->count() . " books");
        $this->info("  Over 4 hours:  " . Book::where('reading_minutes', '>', 240)->count() . " books");
    }
}
