{{--
  FILE: resources/views/books/show.blade.php
--}}
@extends('layouts.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
    --orange:#f97316; --orange-dark:#ea580c;
    --orange-soft:#fff7ed; --cream:#fffbf5;
    --charcoal:#1a1a2e; --gray:#6b7280;
}
*  { box-sizing:border-box; }
body { font-family:'DM Sans',sans-serif; background:var(--cream); margin:0; }

/* ── Navbar ── */
.show-navbar {
    background:white; border-bottom:1.5px solid #fed7aa;
    position:sticky; top:0; z-index:100;
    box-shadow:0 2px 16px rgba(249,115,22,0.08);
}
.show-navbar-inner {
    max-width:960px; margin:0 auto; padding:0 24px;
    height:60px; display:flex; align-items:center; justify-content:space-between;
}

/* ── Page wrap ── */
.show-wrap { max-width:960px; margin:0 auto; padding:40px 24px 60px; }

/* ── Book hero ── */
.book-hero {
    display:flex; gap:40px; align-items:flex-start;
    margin-bottom:36px; flex-wrap:wrap;
}
.book-cover-large {
    width:220px; height:330px; flex-shrink:0;
    border-radius:16px; overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,0.22);
    position:relative;
}
.book-cover-large img  { width:100%; height:100%; object-fit:cover; display:block; }
.book-cover-fallback {
    width:100%; height:100%; display:flex;
    flex-direction:column; align-items:center; justify-content:center;
    background:linear-gradient(145deg,#f97316,#fb923c);
    padding:20px; text-align:center;
}
.book-cover-fallback span { font-size:52px; margin-bottom:12px; }
.book-cover-fallback p   { color:white; font-size:14px; font-weight:700; margin:0; line-height:1.4; }

.book-meta        { flex:1; min-width:240px; }
.book-meta h1 {
    font-family:'Playfair Display',serif;
    font-size:clamp(1.5rem,4vw,2.2rem); font-weight:900;
    color:var(--charcoal); margin:0 0 8px; line-height:1.2;
}
.author-line { color:var(--orange); font-size:1rem; font-weight:600; margin:0 0 18px; }

/* ── Emotion tag ── */
.emotion-tag {
    display:inline-flex; align-items:center; gap:6px;
    background:var(--orange-soft); border:1.5px solid #fed7aa;
    color:var(--orange); font-weight:700; font-size:13px;
    padding:6px 14px; border-radius:99px; margin-bottom:18px;
}

/* ── Meta badges ── */
.meta-badges { display:flex; flex-wrap:wrap; gap:10px; margin-bottom:22px; }
.meta-badge {
    background:white; border:1.5px solid #e5e7eb;
    border-radius:10px; padding:8px 16px; text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.04);
}
.meta-badge .badge-label { font-size:10px; color:var(--gray); font-weight:600; letter-spacing:0.8px; display:block; margin-bottom:2px; }
.meta-badge .badge-value { font-size:1rem; font-weight:700; color:var(--charcoal); }

/* ── Action buttons ── */
.action-buttons { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:0; }
.btn-primary {
    display:inline-flex; align-items:center; gap:8px;
    background:var(--orange); color:white; text-decoration:none;
    padding:11px 22px; border-radius:12px; font-weight:700; font-size:14px;
    box-shadow:0 4px 16px rgba(249,115,22,0.3);
    transition:all 0.2s; border:none; cursor:pointer; font-family:'DM Sans',sans-serif;
}
.btn-primary:hover { background:var(--orange-dark); transform:translateY(-1px); color:white; }
.btn-outline {
    display:inline-flex; align-items:center; gap:8px;
    background:white; color:var(--charcoal); text-decoration:none;
    padding:11px 22px; border-radius:12px; font-weight:600; font-size:14px;
    border:1.5px solid #e5e7eb; transition:all 0.2s;
    cursor:pointer; font-family:'DM Sans',sans-serif;
}
.btn-outline:hover { border-color:var(--orange); color:var(--orange); }

/* ── Cards ── */
.info-card {
    background:white; border-radius:16px; padding:28px;
    box-shadow:0 4px 20px rgba(0,0,0,0.05);
    margin-bottom:24px; border:1px solid #f3f4f6;
}
.info-card h3 {
    font-size:11px; font-weight:700; letter-spacing:1.2px;
    color:var(--gray); text-transform:uppercase; margin:0 0 14px;
}

/* ── Description text ── */
.desc-text {
    color:#374151; line-height:1.9; font-size:15px; margin:0;
    white-space:pre-line;
}

/* ── Rating stars ── */
.stars { display:flex; justify-content:center; gap:10px; margin-bottom:14px; }
.star  { font-size:38px; cursor:pointer; transition:transform 0.15s; user-select:none; }
.star:hover { transform:scale(1.2); }
.submit-rating {
    width:100%; background:var(--orange); color:white; border:none;
    border-radius:10px; padding:13px; font-size:15px; font-weight:700;
    cursor:pointer; font-family:'DM Sans',sans-serif; transition:background 0.2s;
}
.submit-rating:hover { background:var(--orange-dark); }

/* ── Similar scroll ── */
.similar-scroll {
    display:flex; gap:16px; overflow-x:auto;
    padding:8px 4px 16px; scrollbar-width:none;
}
.similar-scroll::-webkit-scrollbar { display:none; }

/* ── Toast notification ── */
.toast {
    position:fixed; top:24px; right:24px; z-index:9999;
    background:var(--charcoal); color:white;
    padding:14px 22px; border-radius:12px; font-weight:600;
    font-size:14px; box-shadow:0 8px 32px rgba(0,0,0,0.2);
    transform:translateX(120%); transition:transform 0.35s cubic-bezier(.34,1.56,.64,1);
    display:flex; align-items:center; gap:10px;
    border-left:4px solid var(--orange);
}
.toast.show { transform:translateX(0); }

/* ── Animations ── */
@keyframes fadeUp { from{opacity:0;transform:translateY(18px);}to{opacity:1;transform:translateY(0);} }
.fade-up { animation:fadeUp 0.5s ease both; }
.fade-up:nth-child(2) { animation-delay:.08s; }
.fade-up:nth-child(3) { animation-delay:.16s; }

@media(max-width:600px) {
    .book-hero { flex-direction:column; align-items:center; text-align:center; }
    .book-cover-large { width:180px; height:270px; }
    .meta-badges { justify-content:center; }
    .action-buttons { justify-content:center; }
}
</style>

{{-- Toast --}}
<div class="toast" id="toast">
    <span id="toast-icon">✓</span>
    <span id="toast-msg">Done!</span>
</div>

{{-- Navbar --}}
<nav class="show-navbar">
    <div class="show-navbar-inner">
        <a href="{{ route('books.index') }}"
           style="display:flex;align-items:center;gap:8px;text-decoration:none;">
            <span style="font-size:22px;">📚</span>
            <span style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:900;color:#f97316;">BookHaven</span>
        </a>
        <div style="display:flex;align-items:center;gap:12px;">
            {{-- Search bar in navbar --}}
            <form action="{{ route('books.index') }}" method="GET"
                  style="display:flex;align-items:center;gap:8px;">
                <div style="position:relative;">
                    <span style="position:absolute;left:10px;top:50%;transform:translateY(-50%);font-size:14px;">🔍</span>
                    <input type="text" name="search"
                           placeholder="Search books…"
                           style="border:1.5px solid #e5e7eb;border-radius:8px;
                                  padding:7px 12px 7px 32px;font-size:13px;
                                  font-family:'DM Sans',sans-serif;outline:none;width:200px;
                                  transition:border-color 0.2s;"
                           onfocus="this.style.borderColor='#f97316'"
                           onblur="this.style.borderColor='#e5e7eb'">
                </div>
                <button type="submit"
                        style="background:#f97316;color:white;border:none;border-radius:8px;
                               padding:7px 14px;font-size:13px;font-weight:600;
                               cursor:pointer;font-family:'DM Sans',sans-serif;">
                    Go
                </button>
            </form>
            <a href="{{ url()->previous() }}"
               style="color:#f97316;text-decoration:none;font-weight:600;font-size:14px;">
                ← Back
            </a>
        </div>
    </div>
</nav>

<div class="show-wrap">

    {{-- ── BOOK HERO ── --}}
    <div class="book-hero fade-up">

        {{-- Cover --}}
        @php
            $cover = null;
            if (!empty($book->cover_url))            $cover = $book->cover_url;
            elseif (!empty($book->google_cover_url)) $cover = $book->google_cover_url;
            elseif (!empty($book->isbn))             $cover = 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-L.jpg';
            elseif (!empty($book->olid))             $cover = 'https://covers.openlibrary.org/b/olid/'.$book->olid.'-L.jpg';
        @endphp

        <div class="book-cover-large">
            @if($cover)
            <img src="{{ $cover }}" alt="{{ $book->title }}"
                 onerror="this.style.display='none';document.getElementById('show-fb').style.display='flex';">
            @endif
            <div id="show-fb" class="book-cover-fallback"
                 style="display:{{ $cover?'none':'flex' }};">
                <span>📖</span>
                <p>{{ $book->title }}</p>
            </div>
        </div>

        {{-- Meta info --}}
        <div class="book-meta">
            <h1>{{ $book->title }}</h1>
            <p class="author-line">by {{ $book->authors }}</p>

            @if($book->emotion)
            @php
                $emojiMap=['Happy'=>'😊','Sad'=>'😢','Romantic'=>'💕','Thrilling'=>'⚡',
                           'Scary'=>'👻','Motivational'=>'💪','Calm'=>'🧘',
                           'Mysterious'=>'🔍','Nostalgic'=>'🕰️','Fun'=>'🎉'];
            @endphp
            <div class="emotion-tag">
                {{ $emojiMap[$book->emotion] ?? '🎭' }} {{ $book->emotion }} Mood
            </div>
            @endif

            {{-- Badges --}}
            <div class="meta-badges">
                @if($book->average_rating > 0)
                <div class="meta-badge">
                    <span class="badge-label">RATING</span>
                    <span class="badge-value" style="color:#f97316;">⭐ {{ number_format($book->average_rating,1) }}</span>
                </div>
                @endif
                @if($book->ratings_count > 0)
                <div class="meta-badge">
                    <span class="badge-label">REVIEWS</span>
                    <span class="badge-value">{{ number_format($book->ratings_count) }}</span>
                </div>
                @endif
                @if($book->num_pages > 0)
                <div class="meta-badge">
                    <span class="badge-label">PAGES</span>
                    <span class="badge-value">{{ $book->num_pages }}</span>
                </div>
                @endif
                @if($book->genre)
                <div class="meta-badge">
                    <span class="badge-label">GENRE</span>
                    <span class="badge-value">{{ $book->genre }}</span>
                </div>
                @endif
                @if($book->published_date)
                <div class="meta-badge">
                    <span class="badge-label">YEAR</span>
                    <span class="badge-value">
                        {{ \Carbon\Carbon::parse($book->published_date)->format('Y') }}
                    </span>
                </div>
                @endif
            </div>
@php
    $readMins = $book->reading_minutes
        ?? ($book->num_pages > 0 ? round(($book->num_pages * 280) / 250) : null);
@endphp

@if($readMins)
<div class="meta-badge" style="background:#f0f9ff;border-color:#bae6fd;">
    <span class="badge-label">READ TIME</span>
    <span class="badge-value" style="color:#0284c7;font-size:0.9rem;">
        ⏱
        @if($readMins >= 60)
            {{ floor($readMins/60) }}h{{ $readMins%60>0 ? ' '.($readMins%60).'m' : '' }}
        @else
            {{ $readMins }}m
        @endif
    </span>
</div>
@endif
            {{-- Action buttons --}}
            <div class="action-buttons">
                {{-- Amazon --}}
                <a href="https://www.amazon.com/s?k={{ urlencode($book->isbn ?? $book->title) }}"
                   target="_blank" class="btn-primary">
                    🛒 Buy on Amazon
                </a>

                {{-- Search similar by genre --}}
                <a href="{{ route('books.index', ['filter_genre' => $book->genre]) }}"
                   class="btn-outline">
                    📚 More {{ $book->genre }}
                </a>

                {{-- Search similar by author --}}
                @php $firstAuthor = trim(explode(',', $book->authors)[0]); @endphp
                <a href="{{ route('books.index', ['search' => $firstAuthor]) }}"
                   class="btn-outline">
                    ✍️ More by Author
                </a>

                @auth
                {{-- Want to Read --}}
                <button onclick="updateReadingList({{ $book->id }}, 'want_to_read')"
                        class="btn-outline" id="btn-want">
                    🔖 Want to Read
                </button>

                {{-- Currently Reading --}}
                <button onclick="updateReadingList({{ $book->id }}, 'reading')"
                        class="btn-outline" id="btn-reading"
                        style="background:#fff7ed;border-color:#fed7aa;color:#f97316;">
                    📖 Reading
                </button>

                {{-- Mark as Read --}}
                <button onclick="updateReadingList({{ $book->id }}, 'read')"
                        class="btn-outline" id="btn-read"
                        style="background:#f0fdf4;border-color:#86efac;color:#16a34a;">
                    ✅ Mark as Read
                </button>
                @endauth
            </div>
        </div>
    </div>

    {{-- ── DESCRIPTION ── --}}
    <div class="info-card fade-up">
        <h3>About This Book</h3>

        @php
            $desc = trim($book->description ?? '');
        @endphp

        @if(strlen($desc) > 20)
            {{-- Description exists — show it properly --}}
            <p class="desc-text">{{ $desc }}</p>
        @else
            {{-- No description — fetch live --}}
            <div id="desc-loading" style="display:flex;align-items:center;gap:10px;color:var(--gray);font-size:14px;">
                <span style="animation:spin 1s linear infinite;display:inline-block;">⏳</span>
                Loading description…
            </div>
            <p id="desc-text" class="desc-text" style="display:none;"></p>
            <p id="desc-none" style="color:var(--gray);font-style:italic;font-size:14px;display:none;">
                No description available yet.
            </p>
            <style>@keyframes spin{from{transform:rotate(0)}to{transform:rotate(360deg)}}</style>
        @endif
    </div>

    {{-- ── RATE THIS BOOK ── --}}
    @auth
    <div class="info-card fade-up" style="text-align:center;">
        <h3>Rate This Book</h3>

        @php
            $userRating = \DB::table('book_user_ratings')
                ->where('user_id', auth()->id())
                ->where('book_id', $book->id)
                ->value('rating');
        @endphp

        @if($userRating)
        <p style="color:var(--orange);font-weight:600;font-size:14px;margin:0 0 12px;">
            Your rating: ⭐ {{ $userRating }}/5
        </p>
        @endif

        <div class="stars">
            @for($i = 1; $i <= 5; $i++)
            <span class="star" id="star-{{ $i }}"
                  onclick="setRating({{ $i }})"
                  onmouseover="hoverStar({{ $i }})"
                  onmouseout="resetStars()">
                {{ $userRating && $i <= $userRating ? '⭐' : '☆' }}
            </span>
            @endfor
        </div>

        <p id="rating-label" style="color:var(--gray);font-size:13px;margin:0 0 16px;">
            {{ $userRating ? 'Update your rating' : 'Click a star to rate' }}
        </p>

        <form method="POST" action="/books/{{ $book->id }}/rate">
            @csrf
            <input type="hidden" name="rating" id="rating-input"
                   value="{{ $userRating ?? '' }}">
            <button type="submit" class="submit-rating">
                {{ $userRating ? 'Update Rating' : 'Submit Rating' }}
            </button>
        </form>
    </div>
    @else
    <div class="info-card fade-up" style="text-align:center;background:var(--orange-soft);border-color:#fed7aa;">
        <p style="font-size:15px;font-weight:600;color:var(--charcoal);margin:0 0 12px;">
            ⭐ Want to rate this book?
        </p>
        <a href="{{ route('login') }}" class="btn-primary" style="display:inline-flex;">
            Login to Rate
        </a>
    </div>
    @endauth

    {{-- ── SIMILAR BOOKS ── --}}
    @if(isset($similarBooks) && $similarBooks->count())
    <div class="fade-up" style="margin-top:40px;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.3rem;
                   font-weight:700;color:var(--charcoal);margin:0 0 20px;">
            📚 You Might Also Like
        </h2>
        <div class="similar-scroll">
            @foreach($similarBooks as $similar)
                @include('partials.book-card', ['book' => $similar])
            @endforeach
        </div>
    </div>
    @endif

</div>

<script>
// ── Star Rating ──────────────────────────
const labels = ['','Didn\'t like it','It was ok','Liked it','Really liked it','Amazing! 🔥'];
let selected = {{ $userRating ?? 0 }};

function setRating(val) {
    selected = val;
    document.getElementById('rating-input').value = val;
    updateStars(val);
    document.getElementById('rating-label').textContent = labels[val];
}
function hoverStar(val) { updateStars(val); }
function resetStars()   { updateStars(selected); }
function updateStars(val) {
    for (let i = 1; i <= 5; i++) {
        const s = document.getElementById('star-' + i);
        if (s) {
            s.textContent = i <= val ? '⭐' : '☆';
            s.style.transform = i <= val ? 'scale(1.15)' : 'scale(1)';
        }
    }
}

// ── Toast ────────────────────────────────
function showToast(msg, isError = false) {
    const toast = document.getElementById('toast');
    document.getElementById('toast-msg').textContent = msg;
    document.getElementById('toast-icon').textContent = isError ? '✕' : '✓';
    toast.style.borderLeftColor = isError ? '#ef4444' : '#f97316';
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3000);
}

// ── Reading List ─────────────────────────
function updateReadingList(bookId, status) {
    const labels = {
        'want_to_read': '🔖 Added to Want to Read!',
        'reading':      '📖 Added to Currently Reading!',
        'read':         '✅ Marked as Read!'
    };

    fetch(`/reading-list/${bookId}`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? ''
        },
        body: JSON.stringify({ status })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast(labels[status] ?? 'Updated!');
        } else {
            showToast(data.message ?? 'Error', true);
        }
    })
    .catch(() => showToast('Something went wrong', true));
}

// ── Live Description Fetch ────────────────
@if(strlen(trim($book->description ?? '')) <= 20)
(function() {
    const title   = {{ json_encode($book->title) }};
    const authors = {{ json_encode($book->authors ?? '') }};

    function showDesc(text) {
        document.getElementById('desc-loading').style.display = 'none';
        if (text && text.trim().length > 20) {
            const el = document.getElementById('desc-text');
            el.textContent = text.trim();
            el.style.display = 'block';
            // Save to DB silently
            fetch('/books/{{ $book->id }}/save-description', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? ''
                },
                body: JSON.stringify({ description: text.trim() })
            }).catch(() => {});
        } else {
            document.getElementById('desc-none').style.display = 'block';
        }
    }

    // 1. Open Library
    fetch(`https://openlibrary.org/search.json?title=${encodeURIComponent(title)}&limit=1&fields=key`)
        .then(r => r.json())
        .then(data => {
            const key = data?.docs?.[0]?.key;
            if (!key) throw new Error('no key');
            return fetch(`https://openlibrary.org${key}.json`);
        })
        .then(r => r.json())
        .then(data => {
            let desc = data.description;
            if (typeof desc === 'object') desc = desc?.value;
            if (!desc && data.excerpts?.[0]) desc = data.excerpts[0].excerpt;
            if (desc && desc.trim().length > 20) { showDesc(desc); return; }
            throw new Error('no desc');
        })
        .catch(() => {
            // 2. Google Books fallback
            const q = `intitle:${encodeURIComponent(title)}`;
            fetch(`https://www.googleapis.com/books/v1/volumes?q=${q}&maxResults=3`)
                .then(r => r.json())
                .then(data => {
                    let desc = null;
                    for (const item of data?.items ?? []) {
                        const d = item?.volumeInfo?.description;
                        if (d && d.length > 50) { desc = d; break; }
                    }
                    showDesc(desc);
                })
                .catch(() => showDesc(null));
        });
})();
@endif
</script>

@endsection
