{{--
  FILE: resources/views/books/index.blade.php
  REPLACE the entire file with this content
--}}
@extends('layouts.app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
    --orange:     #f97316;
    --orange-dark:#ea580c;
    --orange-soft:#fff7ed;
    --cream:      #fffbf5;
    --charcoal:   #1a1a2e;
    --gray:       #6b7280;
    --card-w:     160px;
    --card-h:     280px;
    --cover-h:    210px;
    --radius:     14px;
    --shadow:     0 4px 24px rgba(249,115,22,0.13);
}

* { box-sizing: border-box; }

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--cream);
    margin: 0;
}

/* ── Scrollbar hide ── */
.scroll-row::-webkit-scrollbar { display: none; }
.scroll-row { scrollbar-width: none; }

/* ── Section header ── */
.section-head {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}
.section-head h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.45rem;
    font-weight: 700;
    color: var(--charcoal);
    margin: 0;
    white-space: nowrap;
}
.section-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(to right, #fed7aa, transparent);
}
.section-badge {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    padding: 4px 12px;
    border-radius: 99px;
    white-space: nowrap;
}

/* ── Scroll section ── */
.scroll-section { position: relative; }
.scroll-section .scroll-row {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding: 8px 4px 20px;
}
.arrow-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-60%);
    z-index: 10;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid var(--orange);
    background: white;
    color: var(--orange);
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 16px rgba(249,115,22,0.2);
    transition: all 0.2s;
    opacity: 1;
}
.arrow-btn:hover { background: var(--orange); color: white; }
.arrow-btn.left  { left: -22px; }
.arrow-btn.right { right: -22px; }

/* ── Book card ── */
.book-card {
    flex-shrink: 0;
    width: var(--card-w);
    background: white;
    border-radius: var(--radius);
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    overflow: hidden;
    display: flex;
    flex-direction: column;
    transition: transform 0.25s, box-shadow 0.25s;
    cursor: pointer;
}
.book-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 16px 40px rgba(249,115,22,0.18);
}
.book-cover-wrap {
    width: 100%;
    height: var(--cover-h);
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
}
.book-cover-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.4s;
}
.book-card:hover .book-cover-wrap img { transform: scale(1.05); }

/* Hover Overlay */
.book-hover-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(180deg, rgba(26,26,46,0.7) 0%, rgba(26,26,46,0.95) 100%);
    display: flex;
    align-items: flex-end;
    padding: 12px;
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 5;
}
.book-card:hover .book-hover-overlay {
    opacity: 1;
}
.hover-content {
    width: 100%;
}
.hover-title {
    color: white;
    font-size: 12px;
    font-weight: 700;
    margin: 0 0 4px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.hover-author {
    color: #fed7aa;
    font-size: 10px;
    margin: 0 0 6px;
    font-weight: 600;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.hover-description {
    color: #e5e7eb;
    font-size: 10px;
    line-height: 1.4;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.cover-fallback {
    display: none;
    width: 100%;
    height: 100%;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    background: linear-gradient(145deg, #f97316, #fb923c);
    padding: 12px;
    text-align: center;
}
.cover-fallback span { font-size: 36px; margin-bottom: 8px; }
.cover-fallback p {
    color: white;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.4;
    margin: 0;
    display: -webkit-box;
    -webkit-line-clamp: 4;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.book-info {
    display: flex;
    flex-direction: column;
    padding: 10px;
    gap: 3px;
    flex-grow: 1;
}
.book-title {
    font-weight: 600;
    color: var(--charcoal);
    font-size: 11px;
    line-height: 1.4;
    margin: 0;
    min-height: 30px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.book-author {
    color: var(--gray);
    font-size: 10px;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.book-rating {
    color: var(--orange);
    font-size: 11px;
    margin: 0;
}
.book-details-btn {
    display: block;
    margin-top: auto;
    text-align: center;
    background: var(--orange);
    color: white;
    border-radius: 8px;
    padding: 7px 0;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.2s;
    margin-top: 6px;
}
.book-details-btn:hover { background: var(--orange-dark); }

/* ── Search Results Grid ── */
.results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
    gap: 20px;
    margin-bottom: 32px;
}

/* ── Emotion pills ── */
.mood-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 8px 18px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    border: 2px solid #e5e7eb;
    background: white;
    color: var(--gray);
    transition: all 0.2s;
    white-space: nowrap;
}
.mood-pill:hover, .mood-pill.active {
    background: var(--orange);
    color: white;
    border-color: var(--orange);
    box-shadow: 0 4px 16px rgba(249,115,22,0.25);
}

/* ── Filter select ── */
.filter-select {
    border: 2px solid var(--orange);
    border-radius: 10px;
    padding: 10px 40px 10px 14px;
    cursor: pointer;
    outline: none;
    background-color: var(--orange);
    color: white;
    font-weight: 600;
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'><path fill='white' d='M6 8L1 3h10z'/></svg>");
    background-repeat: no-repeat;
    background-position: right 14px center;
    transition: background-color 0.2s;
}
.filter-select:hover { background-color: var(--orange-dark); }

/* ── Search input ── */
.search-input {
    width: 100%;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    padding: 11px 14px 11px 44px;
    font-size: 14px;
    font-family: 'DM Sans', sans-serif;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    background: white;
}
.search-input:focus {
    border-color: var(--orange);
    box-shadow: 0 0 0 3px rgba(249,115,22,0.12);
}

/* ── Page load animation ── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
.fade-up { animation: fadeUp 0.5s ease both; }
.fade-up:nth-child(1) { animation-delay: 0.05s; }
.fade-up:nth-child(2) { animation-delay: 0.1s; }
.fade-up:nth-child(3) { animation-delay: 0.15s; }
.fade-up:nth-child(4) { animation-delay: 0.2s; }
.fade-up:nth-child(5) { animation-delay: 0.25s; }

/* ── Hero ── */
.hero {
    background: linear-gradient(135deg, #f97316 0%, #fb923c 60%, #fbbf24 100%);
    padding: 56px 24px 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='20'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    pointer-events: none;
}
.hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 5vw, 3.2rem);
    font-weight: 900;
    color: white;
    margin: 0 0 12px;
    text-shadow: 0 2px 16px rgba(0,0,0,0.15);
    position: relative;
}
.hero p {
    color: rgba(255,255,255,0.88);
    font-size: 1.05rem;
    margin: 0;
    position: relative;
}

/* ── Stats bar ── */
.stats-bar {
    display: flex;
    justify-content: center;
    gap: 32px;
    flex-wrap: wrap;
    margin-top: 28px;
    position: relative;
}
.stat-item {
    color: white;
    text-align: center;
}
.stat-item .num {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 700;
    display: block;
}
.stat-item .lbl {
    font-size: 12px;
    opacity: 0.8;
    letter-spacing: 0.5px;
}

/* ── Search card floating ── */
.search-card {
    background: white;
    border-radius: 20px;
    padding: 22px 28px;
    margin-top: -36px;
    box-shadow: 0 12px 48px rgba(249,115,22,0.15);
    border: 1px solid #fed7aa;
    position: relative;
    z-index: 10;
}

/* ── Navbar ── */
.navbar {
    background: white;
    border-bottom: 1.5px solid #fed7aa;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 2px 16px rgba(249,115,22,0.08);
}
.navbar-inner {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 28px;
    height: 64px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.nav-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    text-decoration: none;
}
.nav-logo-text {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 900;
    color: var(--orange);
    letter-spacing: -0.5px;
}
.nav-links { display: flex; gap: 4px; align-items: center; }
.nav-link {
    color: var(--gray);
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    padding: 7px 14px;
    border-radius: 8px;
    transition: all 0.2s;
}
.nav-link:hover { background: var(--orange-soft); color: var(--orange); }
.nav-link.active { background: var(--orange); color: white; }

/* ── No results ── */
.no-results {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 20px;
    border: 2px dashed #fed7aa;
}

/* ── Results banner ── */
.results-banner {
    background: white;
    border: 2px solid var(--orange);
    border-radius: 14px;
    padding: 14px 20px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

/* ── Trending badge overlay ── */
.trending-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    z-index: 5;
    background: linear-gradient(135deg, #ef4444, #f97316);
    color: white;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 20px;
    box-shadow: 0 2px 8px rgba(239,68,68,0.35);
}

/* ── Rank badge ── */
.rank-badge {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 5;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 11px;
    font-weight: 800;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

/* ── Emotion badge ── */
.emotion-badge {
    position: absolute;
    bottom: 10px;
    left: 10px;
    right: 10px;
    z-index: 5;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    font-size: 11px;
    font-weight: 700;
    padding: 5px 10px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(99,102,241,0.4);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* ── Login prompt ── */
.login-prompt {
    display: flex;
    align-items: center;
    padding: 32px 24px;
    background: white;
    border-radius: 16px;
    border: 2px dashed #fed7aa;
    gap: 20px;
    min-width: 300px;
}

/* ── Footer ── */
footer {
    background: var(--charcoal);
    color: rgba(255,255,255,0.6);
    text-align: center;
    padding: 32px 24px;
    margin-top: 40px;
    font-size: 13px;
}
footer span { color: var(--orange); font-weight: 700; }

/* ── Responsive ── */
@media (max-width: 640px) {
    .hero h1 { font-size: 1.8rem; }
    .stats-bar { gap: 16px; }
    .search-card { padding: 16px; margin-top: -20px; border-radius: 14px; }
    .arrow-btn.left  { left: -12px; }
    .arrow-btn.right { right: -12px; }
}
</style>

{{-- ===== NAVBAR ===== --}}
<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('books.index') }}" class="nav-logo">
            <span style="font-size:26px;">📚</span>
            <span class="nav-logo-text">BookHaven</span>
        </a>
        <div class="nav-links">
            <a href="{{ route('books.index') }}" class="nav-link {{ !request()->anyFilled(['search','filter_genre','filter_emotion','filter_language']) ? 'active' : '' }}">Home</a>
            <a href="{{ route('books.index', ['filter_genre' => 'Fiction']) }}" class="nav-link">Fiction</a>
            <a href="{{ route('books.index', ['filter_genre' => 'Fantasy']) }}" class="nav-link">Fantasy</a>
            <a href="{{ route('books.index', ['filter_emotion' => 'Romantic']) }}" class="nav-link">Romance</a>
            @auth
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="nav-link" style="color:#ef4444;">Logout</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">@csrf</form>
            @else
                <a href="{{ route('login') }}" class="nav-link" style="background:var(--orange);color:white;margin-left:8px;">Login</a>
            @endauth
        </div>
    </div>
</nav>

{{-- ===== MAIN WRAPPER ===== --}}
<div style="min-height:100vh; background:var(--cream);">

    {{-- ===== HERO ===== --}}
    @if(!$isFiltering)
    <div class="hero">
        <h1>Find Your Next<br>Favourite Book ✨</h1>
        <p>Thousands of books. Personalised just for you.</p>
        <div class="stats-bar">
            <div class="stat-item">
                <span class="num">{{ number_format(\App\Models\Book::count()) }}+</span>
                <span class="lbl">BOOKS</span>
            </div>
            <div class="stat-item">
                <span class="num">15+</span>
                <span class="lbl">GENRES</span>
            </div>
            <div class="stat-item">
                <span class="num">10</span>
                <span class="lbl">MOODS</span>
            </div>
        </div>
    </div>
    @else
    <div style="background:linear-gradient(135deg,#f97316,#fb923c); padding:28px 24px; text-align:center;">
        <h2 style="font-family:'Playfair Display',serif; color:white; margin:0; font-size:1.5rem;">
            Search Results
        </h2>
    </div>
    @endif

    {{-- ===== SEARCH + FILTERS ===== --}}
    <div style="max-width:1280px; margin:0 auto; padding:0 40px;">

        <div class="search-card fade-up">
            <form action="{{ route('books.index') }}" method="GET">
                <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center;">

                    {{-- Search input --}}
                    <div style="flex:1; min-width:220px; position:relative;">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:17px;">🔍</span>
                        <input type="text" name="search"
                               class="search-input"
                               placeholder="Search: title, author, description (e.g., 'a book about war')…"
                               value="{{ request('search') }}"
                               title="Search by title, author name, or description content">
                    </div>

                    {{-- Genre --}}
                    <select name="filter_genre" class="filter-select" onchange="this.form.submit()">
                        <option value="" style="background:white;color:#1f2937;">📚 All Genres</option>
                        @foreach(['Fiction','Fantasy','Romance','Thriller','Mystery','Science Fiction','Horror','Biography','Self Help','Adventure','Young Adult','Classic','Psychology','History'] as $g)
                        <option value="{{ $g }}" style="background:white;color:#1f2937;"
                            {{ request('filter_genre')===$g?'selected':'' }}>{{ $g }}</option>
                        @endforeach
                    </select>

                    {{-- Language --}}
                    <select name="filter_language" class="filter-select" onchange="this.form.submit()">
                        <option value="" style="background:white;color:#1f2937;">🌍 All Languages</option>
                        <option value="eng" style="background:white;color:#1f2937;" {{ request('filter_language')==='eng'?'selected':'' }}>English</option>
                        <option value="spa" style="background:white;color:#1f2937;" {{ request('filter_language')==='spa'?'selected':'' }}>Spanish</option>
                    </select>

                    {{-- Mood --}}
                    <select name="filter_emotion" class="filter-select" onchange="this.form.submit()">
                        <option value="" style="background:white;color:#1f2937;">🎭 All Moods</option>
                        @foreach(['Happy'=>'😊','Sad'=>'😢','Romantic'=>'💕','Thrilling'=>'⚡','Scary'=>'👻','Motivational'=>'💪','Calm'=>'🧘','Mysterious'=>'🔍','Nostalgic'=>'🕰️','Fun'=>'🎉'] as $em=>$ico)
                        <option value="{{ $em }}" style="background:white;color:#1f2937;"
                            {{ request('filter_emotion')===$em?'selected':'' }}>{{ $ico }} {{ $em }}</option>
                        @endforeach
                    </select>

                    {{-- Search button --}}
                    <button type="submit"
                            style="background:var(--orange);color:white;border:none;border-radius:10px;
                                   padding:11px 28px;font-weight:700;font-size:14px;cursor:pointer;
                                   font-family:'DM Sans',sans-serif;transition:background 0.2s;white-space:nowrap;"
                            onmouseover="this.style.background='#ea580c'"
                            onmouseout="this.style.background='#f97316'">
                        Search
                    </button>

                    @if($isFiltering)
                    <a href="{{ route('books.index') }}"
                       style="background:#fee2e2;color:#ef4444;text-decoration:none;
                              padding:11px 18px;border-radius:10px;font-size:13px;font-weight:700;">
                        ✕ Clear
                    </a>
                    @endif

                </div>
            </form>
        </div>

        {{-- ===== MOOD PILLS ===== --}}
        <div style="margin-top:20px; display:flex; flex-wrap:wrap; gap:8px; align-items:center;" class="fade-up">
            <span style="font-size:13px;font-weight:600;color:var(--gray);margin-right:4px;">Mood:</span>
            @php
                $moods = ['Happy'=>'😊','Sad'=>'😢','Romantic'=>'💕','Thrilling'=>'⚡','Scary'=>'👻','Motivational'=>'💪','Calm'=>'🧘','Mysterious'=>'🔍','Nostalgic'=>'🕰️','Fun'=>'🎉'];
                $activeEmotion = request('filter_emotion');
            @endphp
            <a href="{{ route('books.index', request()->except('filter_emotion')) }}"
               class="mood-pill {{ !$activeEmotion ? 'active' : '' }}">
                🎭 All
            </a>
            @foreach($moods as $em => $ico)
            <a href="{{ route('books.index', array_merge(request()->except('filter_emotion'), ['filter_emotion'=>$em])) }}"
               class="mood-pill {{ $activeEmotion===$em ? 'active' : '' }}">
                {{ $ico }} {{ $em }}
            </a>
            @endforeach
        </div>
{{-- ===== READING TIME WIDGET ===== --}}
<div class="fade-up"
     style="background:linear-gradient(135deg,#1a1a2e,#0f3460);
            border-radius:20px; padding:28px 32px; margin-top:24px;
            display:flex; align-items:center; gap:32px; flex-wrap:wrap;
            box-shadow:0 8px 32px rgba(0,0,0,0.15);">

    <div style="flex-shrink:0;">
        <div style="font-size:44px;line-height:1;">⏱️</div>
    </div>

    <div style="flex:1;min-width:200px;">
        <h3 style="font-family:'Playfair Display',serif;font-size:1.2rem;
                   font-weight:700;color:white;margin:0 0 4px;">
            How long do you have?
        </h3>
        <p style="color:rgba(255,255,255,0.6);font-size:13px;margin:0;">
            Find books that perfectly fit your reading session.
        </p>
    </div>

    {{-- Quick preset buttons --}}
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        @foreach([15=>'15m',30=>'30m',60=>'1h',120=>'2h',180=>'3h'] as $mins=>$label)
        <a href="{{ route('books.reading-time', ['minutes'=>$mins]) }}"
           style="display:inline-flex;align-items:center;justify-content:center;
                  padding:9px 16px;border-radius:99px;font-size:13px;font-weight:700;
                  text-decoration:none;border:2px solid rgba(255,255,255,0.2);
                  background:rgba(255,255,255,0.08);color:white;
                  transition:all 0.2s;"
           onmouseover="this.style.background='#f97316';this.style.borderColor='#f97316';"
           onmouseout="this.style.background='rgba(255,255,255,0.08)';this.style.borderColor='rgba(255,255,255,0.2)';">
            {{ $label }}
        </a>
        @endforeach

        <a href="{{ route('books.reading-time') }}"
           style="display:inline-flex;align-items:center;gap:6px;
                  padding:9px 20px;border-radius:99px;font-size:13px;font-weight:700;
                  text-decoration:none;background:#f97316;color:white;border:2px solid #f97316;
                  transition:all 0.2s;"
           onmouseover="this.style.background='#ea580c';"
           onmouseout="this.style.background='#f97316';">
            Custom ⏱
        </a>
    </div>
</div>


        {{-- ===== CONTENT ===== --}}
        <div style="margin-top:40px;">

        @if($isFiltering)
        {{-- ========== FILTERED RESULTS ========== --}}

            <div class="results-banner fade-up">
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                    <span style="font-size:20px;">🔎</span>
                    <span style="font-weight:600;color:var(--charcoal);font-size:14px;">
                        @if($search)
                            Found in: <span style="color:var(--orange);">{{ $search }}</span>
                        @endif
                        @if($filterGenre) Genre: <span style="color:var(--orange);">{{ $filterGenre }}</span> @endif
                        @if($filterEmotion) Mood: <span style="color:var(--orange);">{{ $filterEmotion }}</span> @endif
                        @if($filterLanguage) · <span style="color:var(--orange);">{{ $filterLanguage==='eng'?'English':'Spanish' }}</span> @endif
                        &nbsp;— <strong style="color:var(--orange);">{{ $books->total() }}</strong> book{{ $books->total() !== 1 ? 's' : '' }} found
                    </span>
                </div>
                <a href="{{ route('books.index') }}"
                   style="background:#fee2e2;color:#ef4444;text-decoration:none;
                          padding:6px 16px;border-radius:8px;font-size:13px;font-weight:700;white-space:nowrap;">
                    ✕ Clear Filters
                </a>
            </div>

            @if($books->count())
                <div class="results-grid">
                    @foreach($books as $book)
                        @include('partials.book-card', ['book' => $book])
                    @endforeach
                </div>
                <div style="margin-bottom:48px;">{{ $books->links() }}</div>
            @else
                <div class="no-results">
                    <span style="font-size:60px;display:block;margin-bottom:16px;">📭</span>
                    <p style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:700;color:var(--charcoal);margin:0 0 8px;">No books found</p>
                    <p style="color:var(--gray);font-size:14px;margin:0 0 24px;">Try a different search or mood filter.</p>
                    <a href="{{ route('books.index') }}"
                       style="background:var(--orange);color:white;text-decoration:none;
                              padding:12px 28px;border-radius:10px;font-weight:700;font-size:14px;">
                        Browse All Books
                    </a>
                </div>
            @endif

        @else
        {{-- ========== HOME SECTIONS ========== --}}

            {{-- TOP BOOKS --}}
            @if($topBooks->count())
            @include('partials.scroll-section', [
                'sectionId'   => 'top-scroll',
                'emoji'       => '🏆',
                'title'       => 'Top Books',
                'badge'       => 'HIGHEST RATED',
                'badgeColor'  => '#f97316',
                'books'       => $topBooks,
                'showRank'    => true,
            ])
            @endif

            {{-- TRENDING --}}
            @if($trendingBooks->count())
            @include('partials.scroll-section', [
                'sectionId'   => 'trending-scroll',
                'emoji'       => '🔥',
                'title'       => 'Trending Now',
                'badge'       => '🔥 HOT',
                'badgeColor'  => '#ef4444',
                'books'       => $trendingBooks,
                'showFire'    => true,
            ])
            @endif

            {{-- FOR YOU --}}
            <div style="margin-bottom:52px;" class="fade-up">
                <div class="section-head">
                    <span style="font-size:22px;">✨</span>
                    <h2>For You</h2>
                    <div class="section-line"></div>
                    <span class="section-badge" style="background:#fb923c;color:white;">RECOMMENDED</span>
                </div>
                <div class="scroll-section">
                    <button class="arrow-btn left" onclick="scrollRow('foryou-scroll',-420)">❮</button>
                    <button class="arrow-btn right" onclick="scrollRow('foryou-scroll',420)">❯</button>
                    <div id="foryou-scroll" class="scroll-row">
                        @auth
                            @forelse($forYouBooks as $book)
                                @include('partials.book-card', ['book' => $book])
                            @empty
                                <p style="color:var(--gray);padding:20px;font-size:14px;">
                                    Rate some books to get personalised recommendations!
                                </p>
                            @endforelse
                        @else
                            <div class="login-prompt">
                                <span style="font-size:40px;flex-shrink:0;">🔒</span>
                                <div>
                                    <p style="font-weight:700;color:var(--charcoal);margin:0 0 6px;font-size:15px;">
                                        Login to get personalised picks
                                    </p>
                                    <p style="color:var(--gray);font-size:13px;margin:0 0 14px;">
                                        We learn your taste and recommend books you'll love.
                                    </p>
                                    <a href="{{ route('login') }}"
                                       style="background:var(--orange);color:white;text-decoration:none;
                                              padding:9px 22px;border-radius:9px;font-weight:700;font-size:13px;">
                                        Login Now →
                                    </a>
                                </div>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- FICTION --}}
            @if($fiction->count())
            @include('partials.scroll-section', [
                'sectionId'  => 'fiction-scroll',
                'emoji'      => '📖',
                'title'      => 'Fiction',
                'badge'      => null,
                'badgeColor' => null,
                'books'      => $fiction,
            ])
            @endif

            {{-- FANTASY --}}
            @if($fantasy->count())
            @include('partials.scroll-section', [
                'sectionId'  => 'fantasy-scroll',
                'emoji'      => '🧙',
                'title'      => 'Fantasy',
                'badge'      => null,
                'badgeColor' => null,
                'books'      => $fantasy,
            ])
            @endif

            {{-- ALL BOOKS --}}
            <div style="margin-bottom:48px;" class="fade-up">
                <div class="section-head">
                    <span style="font-size:22px;">📚</span>
                    <h2>All Books</h2>
                    <div class="section-line"></div>
                </div>
                <div class="scroll-section">
                    <button class="arrow-btn left" onclick="scrollRow('all-scroll',-420)">❮</button>
                    <button class="arrow-btn right" onclick="scrollRow('all-scroll',420)">❯</button>
                    <div id="all-scroll" class="scroll-row">
                        @foreach($books as $book)
                            @include('partials.book-card', ['book' => $book])
                        @endforeach
                    </div>
                </div>
                <div style="margin-top:24px;">{{ $books->links() }}</div>
            </div>

        @endif
        {{-- end isFiltering --}}

        </div>
    </div>

    {{-- FOOTER --}}
    <footer>
        <p style="margin:0;">
            © {{ date('Y') }} <span>BookHaven</span> — Discover books you'll love.
            Built with ❤️ using Laravel + Open Library.
        </p>
    </footer>

</div>

<script>
function scrollRow(id, amount) {
    const element = document.getElementById(id);
    if (element) {
        element.scrollBy({ left: amount, behavior: 'smooth' });
        // Update button visibility after scroll
        setTimeout(() => updateScrollButtons(id), 300);
    }
}

function updateScrollButtons(scrollId) {
    const scrollElement = document.getElementById(scrollId);
    if (!scrollElement) return;

    const parent = scrollElement.closest('.scroll-section');
    if (!parent) return;

    const leftBtn = parent.querySelector('.arrow-btn.left');
    const rightBtn = parent.querySelector('.arrow-btn.right');

    if (!leftBtn || !rightBtn) return;

    const isAtStart = scrollElement.scrollLeft === 0;
    const isAtEnd = scrollElement.scrollLeft + scrollElement.clientWidth >= scrollElement.scrollWidth - 10;

    // Hide left button if at start
    leftBtn.style.display = isAtStart ? 'none' : 'flex';

    // Hide right button if at end
    rightBtn.style.display = isAtEnd ? 'none' : 'flex';
}

// Initialize button visibility on page load
document.addEventListener('DOMContentLoaded', function() {
    // Find all scroll rows and initialize their buttons
    document.querySelectorAll('.scroll-row').forEach(scrollRow => {
        const scrollId = scrollRow.id;
        if (scrollId) {
            updateScrollButtons(scrollId);
            // Also update on scroll
            scrollRow.addEventListener('scroll', () => updateScrollButtons(scrollId));
        }
    });
});
</script>

@endsection
