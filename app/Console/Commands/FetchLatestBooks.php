<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Book;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class FetchLatestBooks extends Command
{
    protected $signature = 'books:fetch-latest
                            {--covers-only        : Only fix missing covers}
                            {--descriptions-only  : Only fix missing descriptions}
                            {--limit=40           : Books per subject per offset}
                            {--source=all         : Source: all | openlibrary | google | gutenberg}
                            {--subjects=          : Comma-separated subjects (blank = all)}
                            {--session=           : Cache session key for live-progress tracking}
                            {--deep               : Use more offsets (slower, more books)}';

    protected $description = 'Fetch books from Open Library + Google Books + Project Gutenberg';

    private string $sessionKey = '';
    private int    $totalSaved = 0;
    private array  $seenTitles = [];   // deduplicate within a run

    // ── Subjects ──────────────────────────────────────────────────────────────
    public const SUBJECTS = [
        // Fiction & Narrative
        'fiction'          => 'Fiction',
        'fantasy'          => 'Fantasy',
        'romance'          => 'Romance',
        'thriller'         => 'Thriller',
        'mystery'          => 'Mystery',
        'science_fiction'  => 'Science Fiction',
        'horror'           => 'Horror',
        'adventure'        => 'Adventure',
        'young_adult'      => 'Young Adult',
        'classic'          => 'Classic',
        'crime'            => 'Crime',
        'drama'            => 'Drama',
        'historical_fiction' => 'Historical Fiction',
        'literary_fiction' => 'Literary Fiction',
        'short_stories'    => 'Short Stories',
        'dystopia'         => 'Dystopia',
        'graphic_novels'   => 'Graphic Novel',
        // Non-fiction
        'biography'        => 'Biography',
        'history'          => 'History',
        'self_help'        => 'Self Help',
        'psychology'       => 'Psychology',
        'philosophy'       => 'Philosophy',
        'science'          => 'Science',
        'business'         => 'Business',
        'politics'         => 'Politics',
        'travel'           => 'Travel',
        'cooking'          => 'Cooking',
        'art'              => 'Art',
        'music'            => 'Music',
        'sports'           => 'Sports',
        'religion'         => 'Religion',
        'nature'           => 'Nature',
        'technology'       => 'Technology',
        'poetry'           => 'Poetry',
    ];

    // ── Google Books genre search terms ───────────────────────────────────────
    private const GOOGLE_QUERIES = [
        'best fiction novels',
        'best fantasy books',
        'best romance novels',
        'best thriller books',
        'best mystery novels',
        'best science fiction',
        'best horror books',
        'best biography books',
        'best self help books',
        'best historical fiction',
        'best young adult novels',
        'classic literature',
        'award winning novels',
        'bestseller fiction 2020',
        'bestseller fiction 2021',
        'bestseller fiction 2022',
        'bestseller fiction 2023',
        'booker prize winners',
        'pulitzer prize fiction',
        'edgar award mystery',
        'hugo award science fiction',
        'nebula award winners',
        'popular dystopian novels',
        'popular adventure books',
        'popular psychology books',
        'popular philosophy books',
    ];

    // ── Entry ─────────────────────────────────────────────────────────────────
    public function handle(): void
    {
        $this->sessionKey = $this->option('session') ?: '';
        $source = $this->option('source');

        $this->pushProgress('started', 'Initialising fetch…', 0);
        $this->info('🚀 Starting book fetch. Source: ' . $source);

        if ($this->option('covers-only')) {
            $this->fixMissingCovers();
        } elseif ($this->option('descriptions-only')) {
            $this->fixMissingDescriptions();
        } else {
            if (in_array($source, ['all', 'openlibrary'])) {
                $this->fetchFromOpenLibrary();
            }
            if (in_array($source, ['all', 'google'])) {
                $this->fetchFromGoogleBooks();
            }
            if (in_array($source, ['all', 'gutenberg'])) {
                $this->fetchFromGutenberg();
            }
            $this->fixMissingCovers();
            $this->fixMissingDescriptions();
        }

        $this->pushProgress('done', "✅ Completed! {$this->totalSaved} books saved.", 100);
        $this->info("✅ All done! Total saved: {$this->totalSaved}");
    }

    // =========================================================================
    // SOURCE 1: Open Library  (subject browsing — very wide catalog)
    // =========================================================================
    private function fetchFromOpenLibrary(): void
    {
        $subjects = self::SUBJECTS;

        $only = $this->option('subjects');
        if ($only) {
            $keys     = array_map('trim', explode(',', $only));
            $subjects = array_filter($subjects, fn($k) => in_array($k, $keys), ARRAY_FILTER_USE_KEY);
        }

        $limit   = (int) $this->option('limit');
        $offsets = $this->option('deep')
            ? [0, 40, 80, 120, 160, 200, 240, 280]
            : [0, 40, 80, 120, 160, 200];

        $total = count($subjects) * count($offsets);
        $step  = 0;

        $this->info('📚 [Open Library] ' . count($subjects) . ' subjects × ' . count($offsets) . ' offsets');

        foreach ($subjects as $subject => $genre) {
            foreach ($offsets as $offset) {
                $step++;
                $pct = (int) ($step / $total * 55);
                $this->pushProgress('fetching', "OL: {$genre} offset:{$offset}", $pct);

                try {
                    $resp = Http::timeout(30)->withoutVerifying()
                                ->get("https://openlibrary.org/subjects/{$subject}.json", [
                                    'limit'  => $limit,
                                    'offset' => $offset,
                                ]);

                    if (!$resp->ok()) { sleep(1); continue; }

                    $works = $resp->json()['works'] ?? [];
                    if (empty($works)) break; // no more results for this subject

                    $saved = 0;
                    foreach ($works as $work) {
                        if ($this->processOpenLibraryWork($work, $genre)) {
                            $saved++;
                            $this->totalSaved++;
                        }
                    }

                    $this->info("  ✅ {$saved} · OL/{$genre} offset:{$offset}");
                    $this->pushProgress('saved', "OL: {$saved} saved · {$genre}", $pct, ['total' => $this->totalSaved]);
                    sleep(1);

                } catch (\Exception $e) {
                    $this->error("  OL error: " . $e->getMessage());
                    sleep(2);
                }
            }
        }
    }

    private function processOpenLibraryWork(array $work, string $genre): bool
    {
        $title = trim($work['title'] ?? '');
        if (empty($title) || $this->isDuplicate($title)) return false;

        $authors = collect($work['authors'] ?? [])
                    ->pluck('name')->filter()->implode(', ') ?: 'Unknown';

        // Cover
        $coverId  = $work['cover_id']          ?? null;
        $olid     = $work['cover_edition_key'] ?? null;
        $coverUrl = null;
        if ($coverId) $coverUrl = "https://covers.openlibrary.org/b/id/{$coverId}-L.jpg";
        elseif ($olid) $coverUrl = "https://covers.openlibrary.org/b/olid/{$olid}-L.jpg";

        $publishedDate = !empty($work['first_publish_year'])
            ? $work['first_publish_year'] . '-01-01' : null;
        $ratingsCount  = $work['want_to_read_count'] ?? $work['already_read_count'] ?? 0;
        $description   = null;
        $avgRating     = 0;
        $isbn          = null;

        // Work detail
        if (!empty($work['key'])) {
            try {
                $d = Http::timeout(8)->withoutVerifying()
                          ->get("https://openlibrary.org{$work['key']}.json");
                if ($d->ok()) {
                    $raw = $d->json()['description'] ?? null;
                    $description = is_array($raw) ? ($raw['value'] ?? null) : $raw;
                }

                $r = Http::timeout(8)->withoutVerifying()
                          ->get("https://openlibrary.org{$work['key']}/ratings.json");
                if ($r->ok()) {
                    $avgRating    = $r->json()['summary']['average'] ?? 0;
                    $ratingsCount = $r->json()['summary']['count']   ?? $ratingsCount;
                }
            } catch (\Exception $e) {}
        }

        // Search fallback for cover + ISBN
        if (!$coverUrl || !$isbn) {
            try {
                $s = Http::timeout(8)->withoutVerifying()
                          ->get('https://openlibrary.org/search.json', [
                              'title'  => $title,
                              'limit'  => 1,
                              'fields' => 'cover_i,isbn',
                          ]);
                if ($s->ok()) {
                    $doc = $s->json()['docs'][0] ?? null;
                    if ($doc) {
                        if (!$coverUrl && !empty($doc['cover_i']))
                            $coverUrl = "https://covers.openlibrary.org/b/id/{$doc['cover_i']}-L.jpg";
                        if (!$isbn && !empty($doc['isbn'][0]))
                            $isbn = $doc['isbn'][0];
                    }
                }
            } catch (\Exception $e) {}
        }

        // Google fallback
        if (!$coverUrl || !$description) {
            $g = $this->fetchFromGoogleApi($title, $authors);
            if ($g) {
                if (!$coverUrl)    $coverUrl    = $g['cover']          ?? null;
                if (!$description) $description = $g['description']    ?? null;
                if (!$isbn)        $isbn        = $g['isbn']           ?? null;
                if (!$publishedDate) $publishedDate = $g['published_date'] ?? null;
            }
        }

        if (empty($description)) {
            $description = $this->stubDescription($title, $authors, $genre);
        } else {
            $description = $this->cleanDescription($description);
        }

        $this->upsertBook($title, $authors, $isbn, $olid, $coverUrl, null,
                          $avgRating, $ratingsCount, $genre, $publishedDate,
                          $description, 'openlibrary');
        $this->markSeen($title);
        return true;
    }

    // =========================================================================
    // SOURCE 2: Google Books API  (query-based — great for recent titles)
    // =========================================================================
    private function fetchFromGoogleBooks(): void
    {
        $this->info('🔍 [Google Books] ' . count(self::GOOGLE_QUERIES) . ' queries');

        $total = count(self::GOOGLE_QUERIES);
        $step  = 0;

        foreach (self::GOOGLE_QUERIES as $query) {
            $step++;
            $pct = 55 + (int) ($step / $total * 25);
            $this->pushProgress('fetching', "Google: \"{$query}\"", $pct);

            // Google Books allows up to startIndex 900 (max 40 per request)
            $startIndexes = $this->option('deep')
                ? [0, 40, 80, 120, 160, 200]
                : [0, 40, 80];

            foreach ($startIndexes as $startIndex) {
                try {
                    $resp = Http::timeout(15)->withoutVerifying()
                                ->get('https://www.googleapis.com/books/v1/volumes', [
                                    'q'          => $query,
                                    'maxResults' => 40,
                                    'startIndex' => $startIndex,
                                    'printType'  => 'books',
                                    'langRestrict' => 'en',
                                    'key'        => env('GOOGLE_BOOKS_API_KEY'),
                                ]);

                    if (!$resp->ok()) { sleep(1); continue; }

                    $items = $resp->json()['items'] ?? [];
                    if (empty($items)) break;

                    $saved = 0;
                    foreach ($items as $item) {
                        if ($this->processGoogleItem($item)) {
                            $saved++;
                            $this->totalSaved++;
                        }
                    }

                    $this->info("  ✅ {$saved} · Google/\"{$query}\" start:{$startIndex}");
                    sleep(1);

                } catch (\Exception $e) {
                    $this->error("  Google error: " . $e->getMessage());
                    sleep(2);
                }
            }
        }
    }

    private function processGoogleItem(array $item): bool
    {
        $info  = $item['volumeInfo'] ?? [];
        $title = trim($info['title'] ?? '');
        if (empty($title) || $this->isDuplicate($title)) return false;

        // Skip items with no useful data
        if (empty($info['authors']) && empty($info['description'])) return false;

        $authors = implode(', ', $info['authors'] ?? ['Unknown']);

        // Cover
        $imageLinks = $info['imageLinks'] ?? [];
        $coverUrl   = null;
        foreach (['extraLarge', 'large', 'medium', 'thumbnail'] as $s) {
            if (!empty($imageLinks[$s])) {
                $coverUrl = str_replace('http://', 'https://', $imageLinks[$s]);
                $coverUrl = preg_replace('/&zoom=\d/', '&zoom=0', $coverUrl);
                break;
            }
        }

        // ISBN
        $isbn = null;
        foreach ($info['industryIdentifiers'] ?? [] as $id) {
            if ($id['type'] === 'ISBN_13') { $isbn = $id['identifier']; break; }
            if ($id['type'] === 'ISBN_10') { $isbn = $id['identifier']; }
        }

        // Published date
        $publishedDate = null;
        if (!empty($info['publishedDate'])) {
            try { $publishedDate = \Carbon\Carbon::parse($info['publishedDate'])->format('Y-m-d'); }
            catch (\Exception $e) {}
        }

        // Genre from categories
        $categories = $info['categories'] ?? [];
        $genre = $this->mapGoogleCategory($categories);

        // Description
        $description = $info['description'] ?? null;
        if ($description) $description = $this->cleanDescription($description);
        else $description = $this->stubDescription($title, $authors, $genre);

        $avgRating    = $info['averageRating']  ?? 0;
        $ratingsCount = $info['ratingsCount']   ?? 0;
        $numPages     = $info['pageCount']       ?? 0;
        $publisher    = $info['publisher']       ?? null;

        $this->upsertBook($title, $authors, $isbn, null, $coverUrl, null,
                          $avgRating, $ratingsCount, $genre, $publishedDate,
                          $description, 'google', $numPages, $publisher);
        $this->markSeen($title);
        return true;
    }

    private function mapGoogleCategory(array $categories): string
    {
        $joined = strtolower(implode(' ', $categories));
        $map = [
            'fiction'         => 'Fiction',
            'fantasy'         => 'Fantasy',
            'romance'         => 'Romance',
            'thriller'        => 'Thriller',
            'mystery'         => 'Mystery',
            'science fiction' => 'Science Fiction',
            'horror'          => 'Horror',
            'biography'       => 'Biography',
            'history'         => 'History',
            'self-help'       => 'Self Help',
            'self help'       => 'Self Help',
            'psychology'      => 'Psychology',
            'philosophy'      => 'Philosophy',
            'adventure'       => 'Adventure',
            'young adult'     => 'Young Adult',
            'classic'         => 'Classic',
            'crime'           => 'Crime',
            'business'        => 'Business',
            'travel'          => 'Travel',
            'cooking'         => 'Cooking',
            'poetry'          => 'Poetry',
            'science'         => 'Science',
        ];
        foreach ($map as $keyword => $genre) {
            if (str_contains($joined, $keyword)) return $genre;
        }
        return 'Fiction'; // default
    }

    // =========================================================================
    // SOURCE 3: Project Gutenberg  (free classics — huge catalog)
    // =========================================================================
    private function fetchFromGutenberg(): void
    {
        $this->info('📜 [Gutenberg] Fetching classic books…');

        $pages = $this->option('deep') ? 20 : 10;
        $this->pushProgress('fetching', 'Gutenberg: starting…', 82);

        for ($page = 1; $page <= $pages; $page++) {
            try {
                $resp = Http::timeout(20)->withoutVerifying()
                            ->get('https://gutendex.com/books/', [
                                'page'      => $page,
                                'languages' => 'en',
                                'sort'      => 'popular',
                            ]);

                if (!$resp->ok()) { sleep(2); continue; }

                $items = $resp->json()['results'] ?? [];
                if (empty($items)) break;

                $saved = 0;
                foreach ($items as $item) {
                    if ($this->processGutenbergItem($item)) {
                        $saved++;
                        $this->totalSaved++;
                    }
                }

                $pct = 82 + (int) ($page / $pages * 8);
                $this->info("  ✅ {$saved} · Gutenberg page:{$page}");
                $this->pushProgress('saved', "Gutenberg p{$page}: {$saved} saved", $pct, ['total' => $this->totalSaved]);
                sleep(1);

            } catch (\Exception $e) {
                $this->error("  Gutenberg error: " . $e->getMessage());
                sleep(2);
            }
        }
    }

    private function processGutenbergItem(array $item): bool
    {
        $title = trim($item['title'] ?? '');
        if (empty($title) || $this->isDuplicate($title)) return false;

        $authors = collect($item['authors'] ?? [])
                    ->map(fn($a) => $a['name'] ?? '')
                    ->filter()->implode(', ') ?: 'Unknown';

        // Gutenberg cover (HTML page → look for cover image)
        $coverUrl = null;
        $formats  = $item['formats'] ?? [];
        foreach ($formats as $mime => $url) {
            if (str_contains($mime, 'image')) { $coverUrl = $url; break; }
        }

        // Try Open Library for a nicer cover
        if (!$coverUrl) {
            try {
                $s = Http::timeout(8)->withoutVerifying()
                          ->get('https://openlibrary.org/search.json', [
                              'title'  => $title,
                              'author' => explode(',', $authors)[0],
                              'limit'  => 1,
                              'fields' => 'cover_i',
                          ]);
                if ($s->ok() && !empty($s->json()['docs'][0]['cover_i'])) {
                    $coverUrl = 'https://covers.openlibrary.org/b/id/' . $s->json()['docs'][0]['cover_i'] . '-L.jpg';
                }
            } catch (\Exception $e) {}
        }

        // Description via Google Books
        $description  = null;
        $publishedDate = null;
        $g = $this->fetchFromGoogleApi($title, $authors);
        if ($g) {
            if ($g['cover'] && !$coverUrl) $coverUrl = $g['cover'];
            $description   = $g['description']   ?? null;
            $publishedDate = $g['published_date'] ?? null;
        }

        if (empty($description)) {
            $description = $this->stubDescription($title, $authors, 'Classic');
        } else {
            $description = $this->cleanDescription($description);
        }

        // Subjects → genre
        $subjects = array_map('strtolower', $item['subjects'] ?? []);
        $genre    = 'Classic';
        $genreMap = ['fiction'=>'Fiction','fantasy'=>'Fantasy','adventure'=>'Adventure',
                     'mystery'=>'Mystery','romance'=>'Romance','horror'=>'Horror',
                     'science fiction'=>'Science Fiction','poetry'=>'Poetry'];
        foreach ($genreMap as $kw => $g2) {
            if (collect($subjects)->contains(fn($s) => str_contains($s, $kw))) {
                $genre = $g2; break;
            }
        }

        $downloadCount = $item['download_count'] ?? 0;

        $this->upsertBook($title, $authors, null, null, $coverUrl, null,
                          0, $downloadCount, $genre, $publishedDate,
                          $description, 'gutenberg');
        $this->markSeen($title);
        return true;
    }

    // =========================================================================
    // SHARED HELPERS
    // =========================================================================
    private function fetchFromGoogleApi(string $title, string $authors = ''): ?array
    {
        try {
            $q = 'intitle:' . $title;
            if ($authors && $authors !== 'Unknown') {
                $q .= '+inauthor:' . explode(',', $authors)[0];
            }

            $resp = Http::timeout(10)->withoutVerifying()
                        ->get('https://www.googleapis.com/books/v1/volumes', [
                            'q'          => $q,
                            'maxResults' => 1,
                            'key'        => env('GOOGLE_BOOKS_API_KEY'),
                        ]);

            if (!$resp->ok()) return null;
            $item = $resp->json()['items'][0] ?? null;
            if (!$item) return null;

            $info       = $item['volumeInfo'] ?? [];
            $imageLinks = $info['imageLinks'] ?? [];
            $cover      = null;

            foreach (['extraLarge', 'large', 'medium', 'thumbnail'] as $s) {
                if (!empty($imageLinks[$s])) {
                    $cover = str_replace('http://', 'https://', $imageLinks[$s]);
                    $cover = preg_replace('/&zoom=\d/', '&zoom=0', $cover);
                    break;
                }
            }

            $isbn = null;
            foreach ($info['industryIdentifiers'] ?? [] as $id) {
                if ($id['type'] === 'ISBN_13') { $isbn = $id['identifier']; break; }
                if ($id['type'] === 'ISBN_10') { $isbn = $id['identifier']; }
            }

            $publishedDate = null;
            if (!empty($info['publishedDate'])) {
                try { $publishedDate = \Carbon\Carbon::parse($info['publishedDate'])->format('Y-m-d'); }
                catch (\Exception $e) {}
            }

            return [
                'cover'          => $cover,
                'description'    => $info['description'] ?? null,
                'isbn'           => $isbn,
                'published_date' => $publishedDate,
                'num_pages'      => $info['pageCount'] ?? 0,
                'publisher'      => $info['publisher'] ?? null,
            ];
        } catch (\Exception $e) {
            return null;
        }
    }

    private function upsertBook(
        string  $title,
        string  $authors,
        ?string $isbn,
        ?string $olid,
        ?string $coverUrl,
        ?string $googleCoverUrl,
        float   $avgRating,
        int     $ratingsCount,
        string  $genre,
        ?string $publishedDate,
        ?string $description,
        string  $source,
        int     $numPages     = 0,
        ?string $publisher    = null
    ): void {
        $data = [
            'authors'          => $authors,
            'genre'            => $genre,
            'language'         => 'eng',
            'description'      => $description,
            'source'           => $source,
            'average_rating'   => round((float) $avgRating, 2),
            'ratings_count'    => $ratingsCount,
        ];

        // Only update these if we have a value (don't overwrite good data)
        if ($isbn)           $data['isbn']           = $isbn;
        if ($olid)           $data['olid']           = $olid;
        if ($coverUrl)       $data['cover_url']      = $coverUrl;
        if ($googleCoverUrl) $data['google_cover_url'] = $googleCoverUrl;
        if ($publishedDate)  $data['published_date'] = $publishedDate;
        if ($numPages > 0)   $data['num_pages']      = $numPages;
        if ($publisher)      $data['publisher']      = $publisher;

        Book::updateOrCreate(['title' => $title], $data);
    }

    // ── Fix missing covers ────────────────────────────────────────────────────
    private function fixMissingCovers(): void
    {
        $books = Book::where(fn($q) => $q->whereNull('cover_url')->orWhere('cover_url', ''))->get();
        if ($books->isEmpty()) { $this->info('✅ No missing covers.'); return; }

        $this->info("🖼️  Fixing {$books->count()} covers…");
        $this->pushProgress('covers', "Fixing {$books->count()} covers…", 90);

        foreach ($books as $i => $book) {
            $coverUrl = null;

            if ($book->isbn)
                $coverUrl = "https://covers.openlibrary.org/b/isbn/{$book->isbn}-L.jpg";
            if (!$coverUrl && $book->olid)
                $coverUrl = "https://covers.openlibrary.org/b/olid/{$book->olid}-L.jpg";

            if (!$coverUrl) {
                try {
                    $r = Http::timeout(8)->withoutVerifying()
                              ->get('https://openlibrary.org/search.json', [
                                  'title' => $book->title, 'limit' => 1, 'fields' => 'cover_i,isbn',
                              ]);
                    if ($r->ok()) {
                        $doc = $r->json()['docs'][0] ?? null;
                        if (!empty($doc['cover_i']))
                            $coverUrl = "https://covers.openlibrary.org/b/id/{$doc['cover_i']}-L.jpg";
                        elseif (!empty($doc['isbn'][0]))
                            $coverUrl = "https://covers.openlibrary.org/b/isbn/{$doc['isbn'][0]}-L.jpg";
                    }
                } catch (\Exception $e) {}
            }

            if (!$coverUrl) {
                $g = $this->fetchFromGoogleApi($book->title, $book->authors);
                if ($g && !empty($g['cover'])) $coverUrl = $g['cover'];
            }

            if ($coverUrl) { $book->update(['cover_url' => $coverUrl]); $this->info("  ✓ {$book->title}"); }
            sleep(1);
        }
    }

    // ── Fix missing descriptions ──────────────────────────────────────────────
    private function fixMissingDescriptions(): void
    {
        $books = Book::where(fn($q) =>
                    $q->whereNull('description')
                      ->orWhere('description', '')
                      ->orWhere('description', 'like', '%not yet available%')
                 )->get();

        if ($books->isEmpty()) { $this->info('✅ No missing descriptions.'); return; }

        $this->info("📝 Fixing {$books->count()} descriptions…");
        $this->pushProgress('descriptions', "Fixing {$books->count()} descriptions…", 95);

        foreach ($books as $book) {
            $description = null;

            // 1) Open Library
            try {
                $s = Http::timeout(8)->withoutVerifying()
                          ->get('https://openlibrary.org/search.json', [
                              'title' => $book->title, 'author' => $book->authors,
                              'limit' => 1, 'fields' => 'key',
                          ]);
                if ($s->ok()) {
                    $key = $s->json()['docs'][0]['key'] ?? null;
                    if ($key) {
                        $d   = Http::timeout(8)->withoutVerifying()->get("https://openlibrary.org{$key}.json");
                        if ($d->ok()) {
                            $raw = $d->json()['description'] ?? null;
                            $description = is_array($raw) ? ($raw['value'] ?? null) : $raw;
                        }
                    }
                }
            } catch (\Exception $e) {}

            // 2) Google Books
            if (!$description) {
                $g = $this->fetchFromGoogleApi($book->title, $book->authors);
                $description = $g['description'] ?? null;
            }

            // 3) Always ensure a description exists
            $description = $description
                ? $this->cleanDescription($description)
                : $this->stubDescription($book->title, $book->authors, $book->genre ?? 'Book');

            $book->update(['description' => $description]);
            $this->info("  ✓ {$book->title}");
            sleep(1);
        }

        $this->info('✅ Descriptions done.');
    }

    // ── Deduplication ─────────────────────────────────────────────────────────
    private function isDuplicate(string $title): bool
    {
        $key = strtolower(trim($title));
        if (isset($this->seenTitles[$key])) return true;
        // Also check DB (only once per title)
        return Book::where('title', $title)->exists();
    }

    private function markSeen(string $title): void
    {
        $this->seenTitles[strtolower(trim($title))] = true;
    }

    // ── Text cleaning ─────────────────────────────────────────────────────────
    private function cleanDescription(?string $text): ?string
    {
        if (empty($text)) return null;
        $text = strip_tags($text);
        $text = preg_replace('/\[([^\]]+)\]\([^\)]+\)/', '$1', $text); // strip MD links
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/\s+/', ' ', trim($text));
        if (mb_strlen($text) > 1500) {
            $text = mb_substr($text, 0, 1500);
            $last = strrpos($text, '.');
            $text = $last > 900 ? substr($text, 0, $last + 1) : rtrim($text) . '…';
        }
        return $text ?: null;
    }

    private function stubDescription(string $title, string $authors, string $genre): string
    {
        $author = explode(',', $authors)[0] ?? 'the author';
        return "{$title} is a {$genre} book by {$author}. "
             . "Explore this title on Goodreads or Open Library for the full synopsis.";
    }

    // ── Cache progress ────────────────────────────────────────────────────────
    private function pushProgress(string $type, string $message, int $pct, array $extra = []): void
    {
        if (!$this->sessionKey) return;
        $key  = "fetch_progress_{$this->sessionKey}";
        $log  = Cache::get($key . '_log', []);
        $entry = ['type'=>$type,'message'=>$message,'pct'=>$pct,'time'=>now()->format('H:i:s'),'extra'=>$extra];
        $log[] = $entry;
        Cache::put($key, array_merge($entry, ['total' => $this->totalSaved]), 3600);
        Cache::put($key . '_log', array_slice($log, -300), 3600);
    }
}
