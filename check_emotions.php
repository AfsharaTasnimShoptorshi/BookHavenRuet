<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Book;

// Check sample books
$books = Book::whereNotNull('emotion')->limit(5)->get();

echo "\n✅ Sample Books with Emotions:\n";
echo str_repeat('=', 80) . "\n\n";

foreach ($books as $book) {
    echo "📖 " . substr($book->title, 0, 45) . "\n";
    echo "   🎭 Emotion: {$book->emotion}\n";
    echo "   📚 Genre: {$book->genre}\n\n";
}

// Check statistics
$emotionCount = Book::whereNotNull('emotion')->count();
$genreCount = Book::whereNotNull('genre')->count();
$total = Book::count();

echo str_repeat('=', 80) . "\n";
echo "📊 Statistics:\n";
echo "   Total Books: " . number_format($total) . "\n";
echo "   With Emotion: " . number_format($emotionCount) . " (" . round(($emotionCount/$total)*100, 1) . "%)\n";
echo "   With Genre: " . number_format($genreCount) . " (" . round(($genreCount/$total)*100, 1) . "%)\n\n";
