<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run()
    {
        Book::create([
            'title' => 'Harry Potter and the Sorcerer\'s Stone',
            'authors' => 'J.K. Rowling',
            'average_rating' => 4.5,
            'isbn' => '1234567890',
            'isbn13' => '1234567890123',
            'language_code' => 'eng',
            'num_pages' => 309,
            'ratings_count' => 5000,
            'text_reviews_count' => 1000,
            'publication_date' => '1997-06-26',
            'publisher' => 'Bloomsbury'
        ]);

        Book::create([
            'title' => 'The Alchemist',
            'authors' => 'Paulo Coelho',
            'average_rating' => 4.0,
            'isbn' => '0987654321',
            'isbn13' => '0987654321123',
            'language_code' => 'eng',
            'num_pages' => 208,
            'ratings_count' => 4000,
            'text_reviews_count' => 900,
            'publication_date' => '1988-01-01',
            'publisher' => 'HarperOne'
        ]);
    }
}