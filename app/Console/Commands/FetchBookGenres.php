<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use App\Services\GoogleBooksService;

class FetchBookGenres extends Command
{
    protected $signature = 'books:fetch-genres';
    protected $description = 'Fetch book genres from Google Books API';

    public function handle()
    {
        $service = new GoogleBooksService();
        $books = Book::all();

        foreach ($books as $book) {
            $genres = $service->getGenresByISBN($book->isbn);
            if (!empty($genres)) {
                $book->genre = $genres[0];
                $book->save();
                $this->info("Updated: {$book->title} => {$book->genre}");
            }
        }

        $this->info('All books updated with genres!');
    }
}
