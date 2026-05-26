<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Book;
use App\Services\EmotionDetectorService;

$detector = new EmotionDetectorService();

echo "=== Sample Books Debug ===\n\n";

$books = Book::take(5)->get();
foreach ($books as $book) {
    echo "Title: " . substr($book->title, 0, 60) . "\n";
    echo "Genre: " . ($book->genre ? $book->genre : "NULL") . "\n";
    echo "Description Length: " . strlen($book->description ?? '') . "\n";
    if ($book->description) {
        echo "Description Sample: " . substr($book->description, 0, 100) . "...\n";
    }

    $emotion = $detector->detect($book->description, $book->genre, $book->title);
    echo "Detected Emotion: " . ($emotion ?? "NULL") . "\n";
    echo "---\n\n";
}

echo "\n=== Testing Detection Directly ===\n";

$testDesc = "A thrilling adventure about a dangerous mission and survival in the war zones";
$testGenre = "Thriller";

$emotion = $detector->detect($testDesc, $testGenre);
echo "Test Description: {$testDesc}\n";
echo "Test Genre: {$testGenre}\n";
echo "Detected: {$emotion}\n";
