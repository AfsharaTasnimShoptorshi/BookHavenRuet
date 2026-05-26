<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Book;

echo "=== Top 30 Genres in Database ===\n\n";

$genres = Book::selectRaw('genre, COUNT(*) as count')
    ->whereNotNull('genre')
    ->groupBy('genre')
    ->orderBy('count', 'DESC')
    ->limit(30)
    ->get();

foreach ($genres as $g) {
    echo "{$g->genre}: {$g->count} books\n";
}
