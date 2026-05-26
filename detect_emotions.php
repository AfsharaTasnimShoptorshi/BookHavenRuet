<?php
// Quick emotion detection script
require 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Book;
use App\Services\EmotionDetectorService;

$detector = new EmotionDetectorService();

// Clear all emotions
echo "🔄 Clearing all emotions for fresh detection...\n";
Book::query()->update(['emotion' => null]);

$books = Book::all();
$total = $books->count();

echo "🎭 Starting emotion detection for {$total} books...\n\n";

$emotionCounts = [];
$detected = 0;
$current = 0;

foreach ($books as $book) {
    $current++;
    $percent = round(($current / $total) * 100);
    echo "\r[{$percent}%] Processing {$current}/{$total} books...";

    // Detect emotion from description, genre, and title
    $emotion = $detector->detect($book->description, $book->genre, $book->title);
    $book->update(['emotion' => $emotion]);

    if ($emotion) {
        $emotionCounts[$emotion] = ($emotionCounts[$emotion] ?? 0) + 1;
        $detected++;
    }
}

echo "\n\n╔════════════════════════════════════════╗\n";
echo "║     📊 EMOTION DETECTION SUMMARY       ║\n";
echo "╚════════════════════════════════════════╝\n\n";

arsort($emotionCounts);
foreach ($emotionCounts as $emotion => $count) {
    $percentage = round(($count / $total) * 100, 1);
    $bar = str_repeat('█', (int)($percentage / 5));
    $bar = str_pad($bar, 20, '░');
    printf("  %-15s | %s | %4d (%.1f%%)\n", $emotion, $bar, $count, $percentage);
}

echo "\n  ✅ Total Detected: {$detected}/{$total}\n";
echo "\n✨ Emotion detection complete!\n";
