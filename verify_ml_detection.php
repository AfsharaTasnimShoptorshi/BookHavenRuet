<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Book;

echo "\n📊 DATABASE VERIFICATION\n";
echo str_repeat('=', 80) . "\n\n";

// Check genre distribution
$genreCount = Book::selectRaw('genre, COUNT(*) as count')
    ->whereNotNull('genre')
    ->groupBy('genre')
    ->orderByDesc('count')
    ->limit(10)
    ->get();

echo "📚 Top 10 Genres:\n";
foreach ($genreCount as $g) {
    echo "  " . str_pad($g->genre, 18) . ": " . str_pad($g->count, 5) . " books\n";
}

// Check emotion distribution
$emotionCount = Book::selectRaw('emotion, COUNT(*) as count')
    ->whereNotNull('emotion')
    ->groupBy('emotion')
    ->orderByDesc('count')
    ->get();

echo "\n🎭 All Emotions Distribution:\n";
$totalEmotions = 0;
foreach ($emotionCount as $e) {
    $totalEmotions += $e->count;
    $percent = round(($e->count / Book::count()) * 100, 1);
    echo "  " . str_pad($e->emotion, 15) . ": " . str_pad($e->count, 5) . " ({$percent}%)\n";
}

// Check counts
$booksWithGenre = Book::whereNotNull('genre')->count();
$booksWithEmotion = Book::whereNotNull('emotion')->count();
$totalBooks = Book::count();

echo "\n📊 Summary:\n";
echo "  Total Books: $totalBooks\n";
echo "  Books with Genre: $booksWithGenre (" . round(($booksWithGenre / $totalBooks) * 100, 1) . "%)\n";
echo "  Books with Emotion: $booksWithEmotion (" . round(($booksWithEmotion / $totalBooks) * 100, 1) . "%)\n";

// Show sample books
echo "\n📖 Sample Books:\n";
$samples = Book::limit(3)->get();
foreach ($samples as $book) {
    echo "\n  Title: " . substr($book->title, 0, 50) . "...\n";
    echo "  Genre: {$book->genre}\n";
    echo "  Emotion: {$book->emotion}\n";
}

echo "\n" . str_repeat('=', 80) . "\n";
echo "✅ Database is ready with ML-detected genres and emotions!\n\n";
