<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookCsvSeeder extends Seeder
{
public function run()
{
    $file = storage_path('app/books.csv');

    if (!file_exists($file)) {
        dd("File not found");
    }

    $handle = fopen($file, "r");

    $header = fgetcsv($handle); // skip header row

    $count = 0;

    while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {

        if (count($row) < 8) {
            continue;
        }

      \App\Models\Book::create([
    'title' => isset($row[1]) ? $row[1] : null,
    'authors' => isset($row[2]) ? $row[2] : null,
    'isbn' => isset($row[3]) ? $row[3] : null,
    'average_rating' => isset($row[4]) ? $row[4] : 0,
    'num_pages' => isset($row[5]) ? $row[5] : null,
    'language' => isset($row[6]) ? $row[6] : 'eng',
    'publisher' => isset($row[7]) ? $row[7] : null,
    'genre' => isset($row[8]) ? $row[8] : 'Fiction',
    'description' => isset($row[9]) ? $row[9] : null,
    'emotion' => isset($row[10]) ? $row[10] : 'Happy',
]);

        $count++;
    }

    fclose($handle);

    dd("Inserted rows: " . $count);
}
}
