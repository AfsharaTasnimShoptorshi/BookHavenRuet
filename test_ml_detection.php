<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Services\EmotionDetectorService;
use App\Services\GenreDetectionService;

// Test sample books
$testBooks = [
    [
        'title' => 'Harry Potter and the Sorcerer\'s Stone',
        'description' => 'A young wizard discovers he is famous in the magical world and attends a magical school.',
    ],
    [
        'title' => 'The Great Gatsby',
        'description' => 'A tragic romance set in the Jazz Age about wealth and love.',
    ],
    [
        'title' => 'The Hunger Games',
        'description' => 'A thrilling survival story in a dystopian future where teenagers fight for their lives.',
    ],
    [
        'title' => 'Dune',
        'description' => 'A science fiction epic about politics and survival on a desert planet.',
    ],
    [
        'title' => 'The Silent Patient',
        'description' => 'A mysterious thriller about a woman who commits murder and never speaks again.',
    ],
];

$emotionDetector = new EmotionDetectorService();
$genreDetector = new GenreDetectionService();

echo "\n📊 Testing ML Detection Services\n";
echo str_repeat('=', 80) . "\n\n";

foreach ($testBooks as $index => $book) {
    echo "Book " . ($index + 1) . ": {$book['title']}\n";

    $emotion = $emotionDetector->detect($book['description'], 'Fiction', $book['title']);
    $genre = $genreDetector->detect($book['title'], $book['description']);

    echo "  🎭 Emotion: " . ($emotion ?? 'Not detected') . "\n";
    echo "  📚 Genre: " . ($genre ?? 'Not detected') . "\n\n";
}

echo str_repeat('=', 80) . "\n";
echo "✅ Test complete! Run the following commands to detect all books:\n\n";
echo "  php artisan books:detect-genres --force\n";
echo "  php artisan books:detect-emotions --force\n\n";
