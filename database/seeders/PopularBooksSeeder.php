<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use Illuminate\Support\Facades\Http;

class PopularBooksSeeder extends Seeder
{
    public function run()
    {
        $books = [
            ['title' => 'To Kill a Mockingbird', 'authors' => 'Harper Lee'],
            ['title' => 'The Great Gatsby', 'authors' => 'F. Scott Fitzgerald'],
            ['title' => '1984', 'authors' => 'George Orwell'],
            ['title' => 'Pride and Prejudice', 'authors' => 'Jane Austen'],
            ['title' => 'The Catcher in the Rye', 'authors' => 'J.D. Salinger'],
            ['title' => 'The Lord of the Rings', 'authors' => 'J.R.R. Tolkien'],
            ['title' => 'Harry Potter and the Philosopher\'s Stone', 'authors' => 'J.K. Rowling'],
            ['title' => 'The Hobbit', 'authors' => 'J.R.R. Tolkien'],
            ['title' => 'Dune', 'authors' => 'Frank Herbert'],
            ['title' => 'Foundation', 'authors' => 'Isaac Asimov'],
            ['title' => 'The Alchemist', 'authors' => 'Paulo Coelho'],
            ['title' => 'The Name of the Wind', 'authors' => 'Patrick Rothfuss'],
            ['title' => 'A Brief History of Time', 'authors' => 'Stephen Hawking'],
            ['title' => 'Sapiens', 'authors' => 'Yuval Noah Harari'],
            ['title' => 'Thinking, Fast and Slow', 'authors' => 'Daniel Kahneman'],
            ['title' => 'Atomic Habits', 'authors' => 'James Clear'],
            ['title' => 'Educated', 'authors' => 'Tara Westover'],
            ['title' => 'The Book Thief', 'authors' => 'Markus Zusak'],
            ['title' => 'Jane Eyre', 'authors' => 'Charlotte Brontë'],
            ['title' => 'Wuthering Heights', 'authors' => 'Emily Brontë'],
            ['title' => 'The Picture of Dorian Gray', 'authors' => 'Oscar Wilde'],
            ['title' => 'Crime and Punishment', 'authors' => 'Fyodor Dostoevsky'],
            ['title' => 'War and Peace', 'authors' => 'Leo Tolstoy'],
            ['title' => 'Moby Dick', 'authors' => 'Herman Melville'],
            ['title' => 'The Odyssey', 'authors' => 'Homer'],
            ['title' => 'The Iliad', 'authors' => 'Homer'],
            ['title' => 'Don Quixote', 'authors' => 'Miguel de Cervantes'],
            ['title' => 'The Divine Comedy', 'authors' => 'Dante Alighieri'],
            ['title' => 'Frankenstein', 'authors' => 'Mary Shelley'],
            ['title' => 'Dracula', 'authors' => 'Bram Stoker'],
            ['title' => 'The Strange Case of Dr Jekyll and Mr Hyde', 'authors' => 'Robert Louis Stevenson'],
            ['title' => 'The Invisible Man', 'authors' => 'H.G. Wells'],
            ['title' => 'The Time Machine', 'authors' => 'H.G. Wells'],
            ['title' => 'Around the World in Eighty Days', 'authors' => 'Jules Verne'],
            ['title' => 'Twenty Thousand Leagues Under the Sea', 'authors' => 'Jules Verne'],
            ['title' => 'Journey to the Center of the Earth', 'authors' => 'Jules Verne'],
            ['title' => 'Gulliver\'s Travels', 'authors' => 'Jonathan Swift'],
            ['title' => 'Robinson Crusoe', 'authors' => 'Daniel Defoe'],
            ['title' => 'The Adventures of Sherlock Holmes', 'authors' => 'Arthur Conan Doyle'],
            ['title' => 'A Study in Scarlet', 'authors' => 'Arthur Conan Doyle'],
            ['title' => 'The Hound of the Baskervilles', 'authors' => 'Arthur Conan Doyle'],
            ['title' => 'The Adventures of Tom Sawyer', 'authors' => 'Mark Twain'],
            ['title' => 'The Adventures of Huckleberry Finn', 'authors' => 'Mark Twain'],
            ['title' => 'Alice\'s Adventures in Wonderland', 'authors' => 'Lewis Carroll'],
            ['title' => 'Through the Looking Glass', 'authors' => 'Lewis Carroll'],
            ['title' => 'The Jungle Book', 'authors' => 'Rudyard Kipling'],
            ['title' => 'Treasure Island', 'authors' => 'Robert Louis Stevenson'],
            ['title' => 'Peter Pan', 'authors' => 'J.M. Barrie'],
            ['title' => 'The Wizard of Oz', 'authors' => 'L. Frank Baum'],
        ];

        $baseUrl = 'https://openlibrary.org';
        $coversUrl = 'https://covers.openlibrary.org';

        foreach ($books as $bookData) {
            if (Book::where('title', $bookData['title'])->exists()) {
                continue; // Skip if already exists
            }

            try {
                // Search Open Library
                $response = Http::timeout(10)
                                ->withoutVerifying()
                                ->get("{$baseUrl}/search.json", [
                                    'title' => $bookData['title'],
                                    'limit' => 1,
                                ]);

                if (!$response->ok()) {
                    $this->createDefaultBook($bookData);
                    continue;
                }

                $docs = $response->json()['docs'] ?? [];
                if (empty($docs)) {
                    $this->createDefaultBook($bookData);
                    continue;
                }

                $doc = $docs[0];

                // Get cover
                $coverUrl = null;
                if (!empty($doc['cover_i'])) {
                    $coverUrl = "{$coversUrl}/b/id/{$doc['cover_i']}-L.jpg";
                } elseif (!empty($doc['isbn'][0])) {
                    $coverUrl = "{$coversUrl}/b/isbn/{$doc['isbn'][0]}-L.jpg";
                }

                // Get description
                $description = '';
                if (!empty($doc['first_sentence'][0])) {
                    $description = $doc['first_sentence'][0];
                }

                Book::create([
                    'title'           => $doc['title'] ?? $bookData['title'],
                    'authors'         => isset($doc['author_name']) ? implode(', ', $doc['author_name']) : $bookData['authors'],
                    'cover_url'       => $coverUrl,
                    'isbn'            => $doc['isbn'][0] ?? null,
                    'language'        => 'English',
                    'num_pages'       => $doc['number_of_pages_median'] ?? 0,
                    'average_rating'  => $doc['ratings_average'] ?? 0,
                    'publisher'       => isset($doc['publisher']) ? implode(', ', array_slice($doc['publisher'], 0, 1)) : 'Unknown',
                    'description'     => $description,
                    'genre'           => 'Classic Literature',
                    'emotion'         => $this->getEmotionForGenre('Classic Literature'),
                ]);

                // Small delay to avoid API throttling
                usleep(200000);

            } catch (\Exception $e) {
                $this->createDefaultBook($bookData);
            }
        }
    }

    private function createDefaultBook($bookData)
    {
        if (!Book::where('title', $bookData['title'])->exists()) {
            Book::create([
                'title'            => $bookData['title'],
                'authors'          => $bookData['authors'],
                'average_rating'   => rand(35, 50) / 10,
                'isbn'             => 'ISBN' . rand(1000, 9999),
                'language'         => 'English',
                'num_pages'        => rand(200, 500),
                'publisher'        => 'Classic Publishers',
                'description'      => 'A timeless classic that has captivated readers for generations.',
                'genre'            => 'Classic Literature',
                'emotion'          => 'Nostalgic',
            ]);
        }
    }

    private function getEmotionForGenre($genre)
    {
        $emotions = ['Nostalgic', 'Motivational', 'Thrilling', 'Mysterious', 'Romantic', 'Calm'];
        return $emotions[array_rand($emotions)];
    }
}
