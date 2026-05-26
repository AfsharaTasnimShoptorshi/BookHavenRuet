<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookUserRating;
use App\Models\UserBookStatus;
use App\Services\BookRecommendationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    protected BookRecommendationService $recommender;

    public function __construct(BookRecommendationService $recommender)
    {
        $this->recommender = $recommender;
    }

    // ── Browse / Home ─────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $search         = trim($request->get('search', ''));
        $filterGenre    = $request->get('filter_genre', '');
        $filterLanguage = $request->get('filter_language', '');
        $filterEmotion  = $request->get('filter_emotion', '');

        $isFiltering = $search || $filterGenre || $filterLanguage || $filterEmotion;

        if ($isFiltering) {
            $query = Book::query();

            // Enhanced search across title, author, genre, and description
            if ($search) {
                $searchTerm = "%{$search}%";
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title',         'like', $searchTerm)
                      ->orWhere('authors',     'like', $searchTerm)
                      ->orWhere('genre',       'like', $searchTerm)
                      ->orWhere('description', 'like', $searchTerm);
                });
            }

            if ($filterGenre)    $query->where('genre',    'like', "%{$filterGenre}%");
            if ($filterLanguage) $query->where('language', 'like', "%{$filterLanguage}%");

            // Emotion filter with ML detection
            if ($filterEmotion) {
                $query->where('emotion', $filterEmotion);
            }

            $books = $query->orderBy('average_rating', 'desc')
                           ->orderBy('ratings_count', 'desc')
                           ->paginate(24)
                           ->withQueryString();

            // Use stored emotions and genres
            $books->each(function ($book) {
                $book->detected_emotion = $book->emotion;
            });

            $topBooks      = collect();
            $trendingBooks = collect();
            $fiction       = collect();
            $fantasy       = collect();
            $forYouBooks   = collect();

        } else {
            $books = Book::orderBy('average_rating', 'desc')
                         ->paginate(24)
                         ->withQueryString();

            // Add detected_emotion to main paginated books
            $books->each(function ($book) {
                $book->detected_emotion = $book->emotion;
            });

            $topBooks = Book::where('average_rating', '>', 0)
                            ->orderBy('average_rating', 'desc')
                            ->limit(50)->get()->shuffle()->take(15);

            // Add detected_emotion to topBooks
            $topBooks->each(function ($book) {
                $book->detected_emotion = $book->emotion;
            });

            $topBookIds = $topBooks->pluck('id');

            $trendingBooks = Book::where('ratings_count', '>', 0)
                                 ->whereNotIn('id', $topBookIds)
                                 ->orderBy('ratings_count', 'desc')
                                 ->limit(50)->get()->shuffle()->take(15);

            // Add detected_emotion to trendingBooks
            $trendingBooks->each(function ($book) {
                $book->detected_emotion = $book->emotion;
            });

            $trendingIds = $trendingBooks->pluck('id');

            $fiction = Book::where('genre', 'like', '%Fiction%')
                           ->whereNotIn('id', $topBookIds->merge($trendingIds))
                           ->inRandomOrder()->limit(15)->get();

            // Add detected_emotion to fiction
            $fiction->each(function ($book) {
                $book->detected_emotion = $book->emotion;
            });

            $fictionIds = $fiction->pluck('id');

            $fantasy = Book::where('genre', 'like', '%Fantasy%')
                           ->whereNotIn('id', $topBookIds->merge($trendingIds)->merge($fictionIds))
                           ->inRandomOrder()->limit(15)->get();

            // Add detected_emotion to fantasy
            $fantasy->each(function ($book) {
                $book->detected_emotion = $book->emotion;
            });

            $fantasyIds    = $fantasy->pluck('id');
            $excludedSoFar = $topBookIds->merge($trendingIds)->merge($fictionIds)->merge($fantasyIds);

            if (auth()->check()) {
                try {
                    $forYouBooks = $this->recommender->getRecommendations(auth()->id(), 15);
                } catch (\Exception $e) {
                    $forYouBooks = Book::whereNotIn('id', $excludedSoFar)->inRandomOrder()->limit(15)->get();
                }
            } else {
                $forYouBooks = Book::whereNotIn('id', $excludedSoFar)->inRandomOrder()->limit(15)->get();
            }

            // Add detected_emotion to forYouBooks
            $forYouBooks->each(function ($book) {
                $book->detected_emotion = $book->emotion;
            });
        }

        return view('books.index', compact(
            'books', 'fiction', 'fantasy',
            'topBooks', 'trendingBooks', 'forYouBooks',
            'filterGenre', 'filterLanguage', 'filterEmotion',
            'search', 'isFiltering'
        ));
    }

    // ── Book detail page ──────────────────────────────────────────────────────
    public function show(Book $book)
    {
        $similarBooks = collect();
        try {
            $similarBooks = $this->recommender->getSimilarBooks($book, 10);
        } catch (\Exception $e) {}

        $userBook = null;
        if (auth()->check()) {
            $userBook = BookUserRating::where('user_id', auth()->id())
                                ->where('book_id', $book->id)
                                ->first();
        }

        return view('books.show', compact('book', 'similarBooks', 'userBook'));
    }

    // ── Rate a book ───────────────────────────────────────────────────────────
    public function rate(Request $request, Book $book)
    {
        $request->validate(['rating' => 'required|integer|min:1|max:5']);

        BookUserRating::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            ['rating'  => $request->rating]
        );

        return redirect()->back()->with('success', 'Rating saved!');
    }
    public function saveDescription(Request $request, Book $book)
{
    $request->validate([
        'description' => 'nullable|string'
    ]);

    if (!$book->description || strlen($book->description) < 20) {
        $book->description = $request->description;
        $book->save();
    }

    return response()->json(['success' => true]);
}





public function readingTime(Request $request)
{
    $minutes = (int) $request->get('minutes', 30);

    // Reading time presets
    $presets = [
        15  => ['label' => '15 min',  'desc' => 'Quick read',        'emoji' => '⚡'],
        30  => ['label' => '30 min',  'desc' => 'Short session',     'emoji' => '☕'],
        60  => ['label' => '1 hour',  'desc' => 'Cozy afternoon',    'emoji' => '📖'],
        120 => ['label' => '2 hours', 'desc' => 'Deep dive',         'emoji' => '🌙'],
        180 => ['label' => '3 hours', 'desc' => 'Long session',      'emoji' => '🔥'],
        300 => ['label' => '5 hours', 'desc' => 'Full day read',     'emoji' => '🏆'],
    ];

    // Allow ±20% tolerance so more books show up
    $tolerance  = 0.20;
    $minMinutes = $minutes * (1 - $tolerance);
    $maxMinutes = $minutes * (1 + $tolerance);

    // Books that fit in the time window
    // For books without reading_minutes, calculate on the fly
    $books = Book::where(function($q) use ($minMinutes, $maxMinutes) {
        $q->whereBetween('reading_minutes', [$minMinutes, $maxMinutes])
          ->orWhere(function($q2) use ($minMinutes, $maxMinutes) {
              // Fallback: calculate from num_pages for books missing reading_minutes
              $q2->whereNull('reading_minutes')
                 ->whereNotNull('num_pages')
                 ->where('num_pages', '>', 0)
                 ->whereRaw('ROUND((num_pages * 280) / 250) BETWEEN ? AND ?', [$minMinutes, $maxMinutes]);
          });
    })
    ->where('num_pages', '>', 0)
    ->orderBy('average_rating', 'desc')
    ->paginate(24)
    ->withQueryString();

    // If not enough books, widen the range
    if ($books->total() < 6) {
        $minMinutes = $minutes * 0.5;
        $maxMinutes = $minutes * 1.5;

        $books = Book::where(function($q) use ($minMinutes, $maxMinutes) {
            $q->whereBetween('reading_minutes', [$minMinutes, $maxMinutes])
              ->orWhere(function($q2) use ($minMinutes, $maxMinutes) {
                  $q2->whereNull('reading_minutes')
                     ->whereNotNull('num_pages')
                     ->where('num_pages', '>', 0)
                     ->whereRaw('ROUND((num_pages * 280) / 250) BETWEEN ? AND ?', [$minMinutes, $maxMinutes]);
              });
        })
        ->where('num_pages', '>', 0)
        ->orderBy('average_rating', 'desc')
        ->paginate(24)
        ->withQueryString();
    }

    // Get current preset info
    $currentPreset = $presets[$minutes] ?? [
        'label' => $minutes . ' min',
        'desc'  => 'Custom time',
        'emoji' => '⏱',
    ];

    return view('books.reading-time', compact('books', 'minutes', 'presets', 'currentPreset'));
}

// ── Update reading list ───────────────────────────────────────────────────
public function updateReadingList(Request $request, Book $book)
{
    $request->validate(['status' => 'required|in:want_to_read,reading,read']);

    $user = Auth::user();

    UserBookStatus::updateOrCreate(
        ['user_id' => $user->id, 'book_id' => $book->id],
        ['status' => $request->status]
    );

    return response()->json([
        'success' => true,
        'message' => 'Reading list updated successfully',
    ]);
}

}
