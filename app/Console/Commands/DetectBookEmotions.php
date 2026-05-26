<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use App\Services\EmotionDetectorService;

class DetectBookEmotions extends Command
{
    protected $signature = 'books:detect-emotions {--force : Force re-detect all books}';
    protected $description = 'Detect emotions for books using ML-based keyword analysis on descriptions';

    public function handle()
    {
        $detector = new EmotionDetectorService();

        // Get all books or only untagged ones
        $query = Book::query();
        if ($this->option('force')) {
            // Clear emotions first if forcing
            $this->warn('🔄 Clearing all emotions for fresh detection...');
            Book::query()->update(['emotion' => null]);
        } else {
            // Only process books without emotions
            $query->whereNull('emotion')->orWhere('emotion', '');
        }

        $books = $query->get();
        $total = $books->count();

        if ($total === 0) {
            $this->info('✅ No books to process.');
            if (!$this->option('force')) {
                $this->line('💡 All books already have emotions detected.');
                $this->line('   Use --force to re-detect all books.');
            }
            return;
        }

        $this->info("🎭 Starting emotion detection for {$total} books...\n");

        $bar = $this->output->createProgressBar($total);
        $bar->setFormat('%current%/%max% [%bar%] %percent:3s%% %message%');
        $bar->setMessage('Processing...');
        $bar->start();

        $emotionCounts = [];
        $noDescription = 0;
        $detected = 0;

        foreach ($books as $book) {
            // Detect from description, genre, and title (with fallback priority)
            $emotion = $detector->detect($book->description, $book->genre, $book->title);
            $book->update(['emotion' => $emotion]);

            if ($emotion) {
                $emotionCounts[$emotion] = ($emotionCounts[$emotion] ?? 0) + 1;
                $detected++;
            } else {
                $emotionCounts['Undetected'] = ($emotionCounts['Undetected'] ?? 0) + 1;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info('╔════════════════════════════════════════╗');
        $this->info('║     📊 EMOTION DETECTION SUMMARY       ║');
        $this->info('╚════════════════════════════════════════╝');
        $this->line('');

        foreach ($emotionCounts as $emotion => $count) {
            $percentage = round(($count / $total) * 100, 1);
            $bar = str_repeat('█', (int)($percentage / 5));
            $bar = str_pad($bar, 20, '░');
            $emotionPad = str_pad($emotion, 15);
            $countPad = str_pad($count, 4, ' ', STR_PAD_LEFT);
            $this->line("  {$emotionPad} | {$bar} | {$countPad} ({$percentage}%)");
        }

        $this->line('');
        $this->info("  ✅ Total Processed: {$detected}/{$total}");
        if ($noDescription > 0) {
            $this->warn("  ⚠️  No description: {$noDescription} books");
        }

        $this->line('');
        $this->info('✨ Emotion detection complete!');
    }
}
