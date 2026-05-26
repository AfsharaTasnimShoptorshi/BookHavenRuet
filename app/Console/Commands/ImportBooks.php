<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use League\Csv\Reader;

class ImportBooks extends Command
{
    protected $signature = 'books:import';
    protected $description = 'Import books from CSV';

    public function handle()
    {
        $file = storage_path('app/books.csv');

        if (!file_exists($file)) {
            $this->error('CSV file not found!');
            return;
        }

        $csv = Reader::createFromPath($file, 'r');
        $csv->setHeaderOffset(0); // first row as header

        foreach ($csv as $record) {
            Book::updateOrCreate(
                ['bookID' => $record['bookID']],
                [
                    'title' => $record['title'],
                    'authors' => $record['authors'],
                    'average_rating' => $record['average_rating'],
                    'isbn' => $record['isbn'],
                    'isbn13' => $record['isbn13'],
                    'language_code' => $record['language_code'],
                    'num_pages' => $record['  num_pages'],
                    'ratings_count' => $record['ratings_count'],
                    'text_reviews_count' => $record['text_reviews_count'],
                    'publication_date' => $record['publication_date'],
                    'publisher' => $record['publisher'],
                ]
            );
        }

        $this->info('Books imported successfully!');
    }
}
