<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Services\OpenLibraryService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    protected $openLibraryService;

    public function __construct(OpenLibraryService $openLibraryService)
    {
        $this->openLibraryService = $openLibraryService;
    }

    /**
     * Search and create a book from Open Library
     */
    public function createFromOpenLibrary(Request $request)
    {
        $request->validate([
            'isbn' => 'nullable|string',
            'title' => 'required|string',
            'author' => 'nullable|string',
        ]);

        $bookData = null;

        // Try ISBN first
        if ($request->isbn) {
            $bookData = $this->openLibraryService->searchByISBN($request->isbn);
        }

        // Fall back to title/author search
        if (!$bookData) {
            if ($request->author) {
                $bookData = $this->openLibraryService->searchByTitleAndAuthor(
                    $request->title,
                    $request->author
                );
            } else {
                $bookData = $this->openLibraryService->searchByTitle($request->title);
            }
        }

        if (!$bookData) {
            return response()->json([
                'error' => 'Book not found in Open Library'
            ], 404);
        }

        // Check if book already exists
        $book = Book::where('isbn', $bookData['isbn'])->first();

        if ($book) {
            return response()->json([
                'message' => 'Book already exists',
                'book' => $book
            ], 409);
        }

        // Create new book
        $book = Book::create([
            'title' => $bookData['title'],
            'authors' => $bookData['authors'],
            'isbn' => $bookData['isbn'],
            'cover_url' => $bookData['cover_url'],
            'publisher' => $bookData['publisher'],
            'language' => $bookData['language'],
        ]);

        return response()->json([
            'message' => 'Book created successfully',
            'book' => $book
        ], 201);
    }

    /**
     * Get book details and cover from Open Library
     */
    public function enrichFromOpenLibrary($bookId)
    {
        $book = Book::findOrFail($bookId);

        $bookData = null;

        if ($book->isbn) {
            $bookData = $this->openLibraryService->searchByISBN($book->isbn);
        } else {
            $bookData = $this->openLibraryService->searchByTitle($book->title);
        }

        if (!$bookData) {
            return response()->json([
                'error' => 'Book not found in Open Library'
            ], 404);
        }

        // Update book with enriched data
        $book->update([
            'authors' => $bookData['authors'],
            'cover_url' => $bookData['cover_url'],
            'publisher' => $bookData['publisher'],
        ]);

        return response()->json([
            'message' => 'Book enriched successfully',
            'book' => $book
        ]);
    }
}
