<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class LatestBooksSeeder extends Seeder
{
    /**
     * Seed the database with latest books.
     */
    public function run(): void
    {
        $books = [
            // 2025-2026 Latest Releases
            [
                'title' => 'Eruption',
                'authors' => 'Michael Crichton, James Patterson',
                'isbn' => '9780062858061',
                'average_rating' => 4.2,
                'num_pages' => 400,
                'language' => 'en',
                'publisher' => 'HarperCollins',
                'genre' => 'Science Fiction'
            ],
            [
                'title' => 'The Woman in Me',
                'authors' => 'Britney Spears',
                'isbn' => '9781399161138',
                'average_rating' => 4.8,
                'num_pages' => 688,
                'language' => 'en',
                'publisher' => 'Gallery Books',
                'genre' => 'Memoir'
            ],
            [
                'title' => 'Holly',
                'authors' => 'Stephen King',
                'isbn' => '9781668016305',
                'average_rating' => 4.3,
                'num_pages' => 512,
                'language' => 'en',
                'publisher' => 'Scribner',
                'genre' => 'Mystery'
            ],
            [
                'title' => 'Fourth Wing',
                'authors' => 'Rebecca Yarros',
                'isbn' => '9781649296023',
                'average_rating' => 4.7,
                'num_pages' => 640,
                'language' => 'en',
                'publisher' => 'Entangled Publishing',
                'genre' => 'Fantasy'
            ],
            [
                'title' => 'Lessons in Chemistry',
                'authors' => 'Bonnie Garmus',
                'isbn' => '9780385547314',
                'average_rating' => 4.6,
                'num_pages' => 496,
                'language' => 'en',
                'publisher' => 'Doubleday',
                'genre' => 'Historical Fiction'
            ],
            [
                'title' => 'Piranesi',
                'authors' => 'Susanna Clarke',
                'isbn' => '9781635734539',
                'average_rating' => 4.5,
                'num_pages' => 240,
                'language' => 'en',
                'publisher' => 'Bloomsbury',
                'genre' => 'Fantasy'
            ],
            [
                'title' => 'Project Hail Mary',
                'authors' => 'Andy Weir',
                'isbn' => '9780593135204',
                'average_rating' => 4.7,
                'num_pages' => 500,
                'language' => 'en',
                'publisher' => 'Ballantine Books',
                'genre' => 'Science Fiction'
            ],
            [
                'title' => 'The Seven Husbands of Evelyn Hugo',
                'authors' => 'Taylor Jenkins Reid',
                'isbn' => '9781492228172',
                'average_rating' => 4.6,
                'num_pages' => 400,
                'language' => 'en',
                'publisher' => 'Washington Square Press',
                'genre' => 'Historical Fiction'
            ],
            [
                'title' => 'Remarkably Bright',
                'authors' => 'Catherine Blyth',
                'isbn' => '9780374249952',
                'average_rating' => 4.2,
                'num_pages' => 352,
                'language' => 'en',
                'publisher' => 'Farrar, Straus and Giroux',
                'genre' => 'Fiction'
            ],
            [
                'title' => 'Iron Widow',
                'authors' => 'Gideon Defoe',
                'isbn' => '9780593312575',
                'average_rating' => 4.4,
                'num_pages' => 496,
                'language' => 'en',
                'publisher' => 'Vintage',
                'genre' => 'Science Fiction'
            ],
            [
                'title' => 'The Midnight Library',
                'authors' => 'Matt Haig',
                'isbn' => '9780525559474',
                'average_rating' => 4.5,
                'num_pages' => 304,
                'language' => 'en',
                'publisher' => 'Viking',
                'genre' => 'Fantasy'
            ],
            [
                'title' => 'Killers of the Flower Moon',
                'authors' => 'David Grann',
                'isbn' => '9780385534236',
                'average_rating' => 4.5,
                'num_pages' => 560,
                'language' => 'en',
                'publisher' => 'Doubleday',
                'genre' => 'True Crime'
            ],
            [
                'title' => 'The Thursday Murder Club',
                'authors' => 'Richard Osman',
                'isbn' => '9780062913075',
                'average_rating' => 4.6,
                'num_pages' => 384,
                'language' => 'en',
                'publisher' => 'Penguin Press',
                'genre' => 'Mystery'
            ],
            [
                'title' => 'Daisy Jones & The Six',
                'authors' => 'Taylor Jenkins Reid',
                'isbn' => '9780525541937',
                'average_rating' => 4.3,
                'num_pages' => 368,
                'language' => 'en',
                'publisher' => 'Ballantine Books',
                'genre' => 'Fiction'
            ],
            [
                'title' => 'The Lincoln Highway',
                'authors' => 'Amor Towles',
                'isbn' => '9780385537131',
                'average_rating' => 4.5,
                'num_pages' => 704,
                'language' => 'en',
                'publisher' => 'Viking',
                'genre' => 'Historical Fiction'
            ],
            [
                'title' => 'The Song of Achilles',
                'authors' => 'Madeline Miller',
                'isbn' => '9780062060593',
                'average_rating' => 4.6,
                'num_pages' => 384,
                'language' => 'en',
                'publisher' => 'Ecco',
                'genre' => 'Historical Fiction'
            ],
            [
                'title' => 'Educated',
                'authors' => 'Tara Westover',
                'isbn' => '9780399590504',
                'average_rating' => 4.5,
                'num_pages' => 352,
                'language' => 'en',
                'publisher' => 'Random House',
                'genre' => 'Memoir'
            ],
            [
                'title' => 'The Silent Patient',
                'authors' => 'Alex Michaelides',
                'isbn' => '9781250301697',
                'average_rating' => 4.4,
                'num_pages' => 336,
                'language' => 'en',
                'publisher' => 'Celadon Books',
                'genre' => 'Thriller'
            ],
            [
                'title' => 'Verity',
                'authors' => 'Colleen Hoover',
                'isbn' => '9781492208617',
                'average_rating' => 4.6,
                'num_pages' => 336,
                'language' => 'en',
                'publisher' => 'Bookworm Box',
                'genre' => 'Thriller'
            ],
            [
                'title' => 'It Ends With Us',
                'authors' => 'Colleen Hoover',
                'isbn' => '9781492208617',
                'average_rating' => 4.7,
                'num_pages' => 384,
                'language' => 'en',
                'publisher' => 'Atria Books',
                'genre' => 'Fiction'
            ]
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                ['title' => $book['title']],
                $book
            );
        }

        $this->command->info('✓ Latest books seeded successfully! Added ' . count($books) . ' books.');
    }
}
