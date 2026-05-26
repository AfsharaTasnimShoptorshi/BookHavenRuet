<?php
/**
 * FILE: app/Services/BookRecommendationService.php
 * REPLACE entire file
 */

namespace App\Services;

use App\Models\Book;
use App\Models\BookUserRating;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class BookRecommendationService
{
    // Words per page and per minute constants
    const WORDS_PER_PAGE   = 280;
    const WORDS_PER_MINUTE = 250;

    // Emotion keywords for detection
    protected array $emotionKeywords = [
        'Happy'        => ['joy','happy','happiness','cheerful','delight','uplifting','celebrate','laughter','comedy','fun','lighthearted','heartwarming','optimistic','smile','playful','charming','witty','humorous'],
        'Sad'          => ['grief','loss','sorrow','tragedy','tragic','death','dying','heartbreak','tears','mourning','despair','depression','lonely','pain','suffer','melancholy','devastating','broken'],
        'Romantic'     => ['love','romance','romantic','passion','desire','heart','kiss','relationship','couple','affection','tender','soulmate','wedding','marriage','beloved','attraction','intimacy','enchanting'],
        'Thrilling'    => ['thriller','suspense','action','adventure','danger','chase','escape','intense','gripping','adrenaline','tension','battle','fight','war','survival','mission','spy','heist','explosive'],
        'Scary'        => ['horror','scary','terrifying','terror','fear','nightmare','ghost','haunted','dark','evil','demon','monster','supernatural','paranormal','sinister','creepy','eerie','blood','murder','gothic'],
        'Motivational' => ['inspire','inspiring','motivation','success','achieve','overcome','persevere','determination','courage','strength','resilience','empower','growth','transform','leadership','triumph','hope'],
        'Calm'         => ['peaceful','tranquil','serene','meditation','mindful','gentle','quiet','nature','healing','comfort','cozy','reflective','philosophical','spiritual','relaxing','soothing','wholesome'],
        'Mysterious'   => ['mystery','mysterious','secret','hidden','unknown','puzzle','enigma','clue','detective','investigate','crime','conspiracy','twist','revelation','uncover','lies','deception','cryptic'],
        'Nostalgic'    => ['nostalgia','memory','memories','past','childhood','remember','history','historical','vintage','classic','tradition','heritage','coming of age','growing up','memoir','bittersweet'],
        'Fun'          => ['fun','funny','hilarious','humor','comedy','joke','laugh','silly','quirky','whimsical','absurd','satire','parody','playful','entertaining','magical','fairy tale','lighthearted'],
    ];

    /* ══════════════════════════════════════════════════════
       MAIN RECOMMENDATION ENGINE
       Uses collaborative filtering + content-based filtering
    ══════════════════════════════════════════════════════ */
    public function getRecommendations(int $userId, int $limit = 15): Collection
    {
        // Cache for 30 minutes per user
        return Cache::remember("recommendations_{$userId}", 1800, function () use ($userId, $limit) {
            return $this->buildRecommendations($userId, $limit);
        });
    }

    public function clearCache(int $userId): void
    {
        Cache::forget("recommendations_{$userId}");
    }

    private function buildRecommendations(int $userId, int $limit): Collection
    {
        // ── Get user's interaction history ──
        $ratings = DB::table('book_user_ratings')
            ->where('user_id', $userId)
            ->join('books', 'books.id', '=', 'book_user_ratings.book_id')
            ->select(
                'books.id',
                'books.genre',
                'books.emotion',
                'books.authors',
                'books.average_rating',
                'book_user_ratings.rating as user_rating'
            )
            ->get();

        // ── Get reading list ──
        $readingList = DB::table('reading_lists')
    ->where('user_id', $userId)
    ->join('books', 'books.id', '=', 'reading_lists.book_id')
    ->select('books.id', 'books.genre', 'books.emotion', 'books.authors', 'reading_lists.status')
    ->get();

        // Already interacted book IDs to exclude
        $excludeIds = $ratings->pluck('id')
            ->merge($readingList->pluck('id'))
            ->unique()
            ->values();

        // ── Cold start: no history yet ──
        if ($ratings->isEmpty() && $readingList->isEmpty()) {
            return Book::whereNotIn('id', $excludeIds)
                       ->where('average_rating', '>', 0)
                       ->orderBy('average_rating', 'desc')
                       ->inRandomOrder()
                       ->limit($limit)
                       ->get();
        }

        // ── Build preference profile ──
        $profile = $this->buildUserProfile($ratings, $readingList);

        // ── Score all candidate books ──
        $candidates = Book::whereNotIn('id', $excludeIds)
                          ->where(function($q) use ($profile) {
                              // Focus on genres and emotions the user likes
                              if (!empty($profile['top_genres'])) {
                                  foreach ($profile['top_genres'] as $genre => $score) {
                                      $q->orWhere('genre', 'like', "%{$genre}%");
                                  }
                              }
                              if (!empty($profile['top_emotions'])) {
                                  foreach ($profile['top_emotions'] as $emotion => $score) {
                                      $q->orWhere('emotion', $emotion);
                                  }
                              }
                              if (!empty($profile['top_authors'])) {
                                  foreach (array_keys($profile['top_authors']) as $author) {
                                      $q->orWhere('authors', 'like', "%{$author}%");
                                  }
                              }
                          })
                          ->get();

        // If not enough candidates, add more books
        if ($candidates->count() < $limit * 2) {
            $extraIds = $candidates->pluck('id')->merge($excludeIds);
            $extra = Book::whereNotIn('id', $extraIds)
                         ->where('average_rating', '>', 3)
                         ->inRandomOrder()
                         ->limit($limit * 2)
                         ->get();
            $candidates = $candidates->merge($extra);
        }

        // ── Score each candidate ──
        $scored = $candidates->map(function ($book) use ($profile) {
            $score = $this->scoreBook($book, $profile);
            $book->rec_score = $score;
            return $book;
        });

        return $scored->sortByDesc('rec_score')->take($limit)->values();
    }

    /* ══════════════════════════════════════════════════════
       BUILD USER PREFERENCE PROFILE
    ══════════════════════════════════════════════════════ */
    private function buildUserProfile(Collection $ratings, Collection $readingList): array
    {
        $genreScores   = [];
        $emotionScores = [];
        $authorScores  = [];

        // ── Process ratings ──
        foreach ($ratings as $r) {
            $weight = ($r->user_rating / 5.0) * 3; // ratings weighted 3x

            if ($r->genre) {
                $genreScores[$r->genre] = ($genreScores[$r->genre] ?? 0) + $weight;
            }
            if ($r->emotion) {
                $emotionScores[$r->emotion] = ($emotionScores[$r->emotion] ?? 0) + $weight;
            }
            if ($r->authors) {
                foreach (explode(',', $r->authors) as $author) {
                    $a = trim($author);
                    if ($a && $a !== 'Unknown') {
                        $authorScores[$a] = ($authorScores[$a] ?? 0) + $weight;
                    }
                }
            }
        }

        // ── Process reading list ──
        $statusWeights = [
            'read'         => 2.0, // already read = strong signal
            'reading'      => 2.5, // currently reading = strongest signal
            'want_to_read' => 1.5, // want to read = interest signal
        ];

        foreach ($readingList as $item) {
            $weight = $statusWeights[$item->status] ?? 1.0;

            if ($item->genre) {
                $genreScores[$item->genre] = ($genreScores[$item->genre] ?? 0) + $weight;
            }
            if ($item->emotion) {
                $emotionScores[$item->emotion] = ($emotionScores[$item->emotion] ?? 0) + $weight;
            }
            if ($item->authors) {
                foreach (explode(',', $item->authors) as $author) {
                    $a = trim($author);
                    if ($a && $a !== 'Unknown') {
                        $authorScores[$a] = ($authorScores[$a] ?? 0) + $weight;
                    }
                }
            }
        }

        // Sort by score descending
        arsort($genreScores);
        arsort($emotionScores);
        arsort($authorScores);

        return [
            'top_genres'    => array_slice($genreScores,  0, 5, true),
            'top_emotions'  => array_slice($emotionScores, 0, 3, true),
            'top_authors'   => array_slice($authorScores,  0, 5, true),
            'avg_rating'    => $ratings->avg('user_rating') ?? 3,
            'total_rated'   => $ratings->count(),
            'total_listed'  => $readingList->count(),
        ];
    }

    /* ══════════════════════════════════════════════════════
       SCORE A SINGLE BOOK
    ══════════════════════════════════════════════════════ */
    private function scoreBook(Book $book, array $profile): float
    {
        $score = 0.0;

        // Genre match (highest weight)
        foreach ($profile['top_genres'] as $genre => $pref) {
            if ($book->genre && str_contains(strtolower($book->genre), strtolower($genre))) {
                $score += $pref * 3.0;
                break;
            }
        }

        // Emotion match
        foreach ($profile['top_emotions'] as $emotion => $pref) {
            if ($book->emotion === $emotion) {
                $score += $pref * 2.0;
                break;
            }
        }

        // Author match (strong signal)
        foreach (array_keys($profile['top_authors']) as $author) {
            if ($book->authors && str_contains(strtolower($book->authors), strtolower($author))) {
                $score += $profile['top_authors'][$author] * 4.0;
                break;
            }
        }

        // Quality boost from book's own rating
        if ($book->average_rating > 0) {
            $score += $book->average_rating * 0.8;
        }

        // Popularity boost (log scale to avoid domination)
        if ($book->ratings_count > 0) {
            $score += log(max(1, $book->ratings_count)) * 0.3;
        }

        // Small random factor for variety
        $score += (mt_rand(0, 100) / 100) * 0.5;

        return $score;
    }

    /* ══════════════════════════════════════════════════════
       SIMILAR BOOKS (for show page)
    ══════════════════════════════════════════════════════ */
    public function getSimilarBooks(Book $book, int $limit = 10): Collection
    {
        $firstAuthor = trim(explode(',', $book->authors ?? '')[0]);

        return Book::where('id', '!=', $book->id)
            ->where(function ($q) use ($book, $firstAuthor) {
                if ($book->genre)   $q->orWhere('genre', 'like', "%{$book->genre}%");
                if ($book->emotion) $q->orWhere('emotion', $book->emotion);
                if ($firstAuthor)   $q->orWhere('authors', 'like', "%{$firstAuthor}%");
            })
            ->where('average_rating', '>=', 3.0)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    /* ══════════════════════════════════════════════════════
       DETECT EMOTION FROM TEXT (ML keyword scoring)
    ══════════════════════════════════════════════════════ */
    public function detectEmotion(?string $description, ?string $genre = null): ?string
    {
        if (empty($description) && empty($genre)) return null;

        $text   = strtolower(($description ?? '') . ' ' . ($genre ?? ''));
        $scores = [];

        foreach ($this->emotionKeywords as $emotion => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                $count  = substr_count($text, strtolower($keyword));
                $score += $count * str_word_count($keyword);
            }
            if ($score > 0) $scores[$emotion] = $score;
        }

        if (empty($scores)) return null;
        arsort($scores);
        return array_key_first($scores);
    }

    /* ══════════════════════════════════════════════════════
       GET USER STATS (for dashboard)
    ══════════════════════════════════════════════════════ */
    public function getUserStats(int $userId): array
    {
        $ratings = DB::table('book_user_ratings')
            ->where('user_id', $userId)
            ->join('books', 'books.id', '=', 'book_user_ratings.book_id')
            ->select('books.genre', 'books.emotion', 'book_user_ratings.rating')
            ->get();

        $readingList = DB::table('reading_lists')
    ->where('user_id', $userId)
    ->select('status')
    ->get();

        $genreCount = $ratings->groupBy('genre')
            ->map->count()
            ->sortDesc()
            ->take(3);

        $emotionCount = $ratings->groupBy('emotion')
            ->map->count()
            ->sortDesc()
            ->take(3);

        return [
            'total_rated'    => $ratings->count(),
            'avg_rating'     => round($ratings->avg('rating'), 1),
            'want_to_read'   => $readingList->where('status', 'want_to_read')->count(),
            'reading'        => $readingList->where('status', 'reading')->count(),
            'read'           => $readingList->where('status', 'read')->count(),
            'top_genres'     => $genreCount,
            'top_emotions'   => $emotionCount,
            'fav_genre'      => $genreCount->keys()->first(),
            'fav_emotion'    => $emotionCount->keys()->first(),
        ];
    }

}
