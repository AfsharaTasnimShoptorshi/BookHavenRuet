<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Services\GenreDetectionService;
use Illuminate\Console\Command;

class DetectBookGenres extends Command
{
    protected $signature = 'books:detect-genres {--force : Force re-detect all books}';
    protected $description = 'Detect and store genres for all books using ML keyword analysis';

    public function handle()
    {
        $genreDetector = new GenreDetectionService();
        $force = $this->option('force');

        if ($force) {
            $this->info('🔄 Forcing re-detection of all genres...');
            Book::query()->update(['genre' => null]);
        }

        $query = Book::query();
        if (!$force) {
            // Only process books with generic Fiction genre
            $query->where(function ($q) {
                $q->whereNull('genre')
                  ->orWhere('genre', '')
                  ->orWhere('genre', 'Fiction');
            });
        }

        $total = $query->count();
        $this->info("📊 Processing {$total} books for genre detection...\n");

        $bar = $this->output->createProgressBar($total);
        $bar->start();

        $processed = 0;
        $detected = 0;
        $genreCounts = [];

        foreach ($query->lazy(1000) as $book) {
            // Detect genre from title and description
            $genre = $genreDetector->detect($book->title, $book->description);

            // Only update if detected AND different from current
            if ($genre && $genre !== $book->genre) {
                $book->update(['genre' => $genre]);
                $detected++;
                $genreCounts[$genre] = ($genreCounts[$genre] ?? 0) + 1;
            }

            $processed++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Summary
        $this->info('╔════════════════════════════════════════╗');
        $this->info('║      📚 GENRE DETECTION SUMMARY        ║');
        $this->info('╚════════════════════════════════════════╝');
        $this->line('');

        arsort($genreCounts); // Sort by count descending
        foreach ($genreCounts as $genre => $count) {
            $percentage = round(($count / max($detected, 1)) * 100, 1);
            $bar = str_repeat('█', (int)($percentage / 5));
            $bar = str_pad($bar, 20, '░');
            $genrePad = str_pad($genre, 18);
            $countPad = str_pad($count, 4, ' ', STR_PAD_LEFT);
            $this->line("  {$genrePad} | {$bar} | {$countPad} ({$percentage}%)");
        }

        $this->newLine();
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Processed', $total],
                ['Genres Detected', $detected],
                ['Success Rate', round(($detected / max($total, 1)) * 100, 2) . '%'],
            ]
        );

        $this->line('');
        $this->info('✨ Genre detection complete!');
    }
}
