<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\UserBookStatus;
use App\Services\BookRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    protected BookRecommendationService $recommender;

    public function __construct(BookRecommendationService $recommender)
    {
        $this->recommender = $recommender;
    }

    /**
     * Show the dashboard for the authenticated user
     */
    public function index()
    {
        $user = Auth::user();

        // Get books the user has read (with ratings)
        $readBooks = $user->readBooks()
            ->with('ratings')
            ->take(12)
            ->get();

        // Get books currently being read
        $readingBooks = $user->readingBooks()
            ->take(8)
            ->get();

        // Get books user wants to read
        $wantToReadBooks = $user->wantToReadBooks()
            ->take(12)
            ->get();

        // Get personalized recommendations
        $recommendedBooks = $this->recommender->getRecommendations($user->id, 12);

        // Get dashboard statistics
        $stats = [
            'total_read' => $user->readBooks()->count(),
            'currently_reading' => $user->readingBooks()->count(),
            'want_to_read' => $user->wantToReadBooks()->count(),
            'total_ratings' => $user->ratings()->count(),
            'avg_rating' => $user->ratings()->avg('rating'),
        ];

        // Get recently updated books (for activity feed)
        $recentActivity = UserBookStatus::where('user_id', $user->id)
            ->with('book')
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'readBooks' => $readBooks,
            'readingBooks' => $readingBooks,
            'wantToReadBooks' => $wantToReadBooks,
            'recommendedBooks' => $recommendedBooks,
            'stats' => $stats,
            'recentActivity' => $recentActivity,
        ]);
    }

    /**
     * Add a book to user's want to read list
     */
    public function addToWantToRead(Request $request, $bookId)
    {
        $user = Auth::user();
        $book = Book::findOrFail($bookId);

        // Check if already in list
        $status = UserBookStatus::where('user_id', $user->id)
            ->where('book_id', $bookId)
            ->first();

        if ($status) {
            // Update if exists
            $status->update(['status' => 'want_to_read']);
        } else {
            // Create new
            UserBookStatus::create([
                'user_id' => $user->id,
                'book_id' => $bookId,
                'status' => 'want_to_read',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Book added to "Want to Read"',
            'status' => 'want_to_read',
        ]);
    }

    /**
     * Mark a book as being read
     */
    public function markAsReading(Request $request, $bookId)
    {
        $user = Auth::user();

        $status = UserBookStatus::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $bookId],
            ['status' => 'reading']
        );

        return response()->json([
            'success' => true,
            'message' => 'Now reading this book',
            'status' => 'reading',
        ]);
    }

    /**
     * Mark a book as read
     */
    public function markAsRead(Request $request, $bookId)
    {
        $user = Auth::user();

        $status = UserBookStatus::updateOrCreate(
            ['user_id' => $user->id, 'book_id' => $bookId],
            [
                'status' => 'read',
                'read_at' => now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Book marked as read',
            'status' => 'read',
            'read_at' => $status->read_at,
        ]);
    }

    /**
     * Remove a book from user's list
     */
    public function removeBook(Request $request, $bookId)
    {
        $user = Auth::user();

        UserBookStatus::where('user_id', $user->id)
            ->where('book_id', $bookId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book removed from your lists',
        ]);
    }

    /**
     * Update notes for a book
     */
    public function updateNotes(Request $request, $bookId)
    {
        $user = Auth::user();
        $request->validate([
            'notes' => 'nullable|string|max:1000',
        ]);

        UserBookStatus::where('user_id', $user->id)
            ->where('book_id', $bookId)
            ->update(['notes' => $request->notes]);

        return response()->json([
            'success' => true,
            'message' => 'Notes updated',
        ]);
    }

    /**
     * Get dashboard data as JSON (for real-time updates)
     */
    public function getDashboardData()
    {
        $user = Auth::user();

        return response()->json([
            'stats' => [
                'total_read' => $user->readBooks()->count(),
                'currently_reading' => $user->readingBooks()->count(),
                'want_to_read' => $user->wantToReadBooks()->count(),
                'total_ratings' => $user->ratings()->count(),
                'avg_rating' => round($user->ratings()->avg('rating'), 1),
            ],
            'recent_activity' => UserBookStatus::where('user_id', $user->id)
                ->with('book')
                ->orderBy('updated_at', 'desc')
                ->take(5)
                ->get()
                ->map(function ($item) {
                    return [
                        'book_title' => $item->book->title,
                        'status' => $item->status,
                        'updated_at' => $item->updated_at->diffForHumans(),
                    ];
                }),
        ]);
    }
}
