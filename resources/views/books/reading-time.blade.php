{{--
  FILE: resources/views/books/reading-time.blade.php
  CREATE this new file
--}}
@extends('layouts.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
    --orange:#f97316; --orange-dark:#ea580c;
    --orange-soft:#fff7ed; --cream:#fffbf5;
    --charcoal:#1a1a2e; --gray:#6b7280;
    --radius:14px;
}
*, *::before, *::after { box-sizing:border-box; }
body { font-family:'DM Sans',sans-serif; background:var(--cream); margin:0; }

/* ── Navbar ── */
.rt-nav {
    background:white; border-bottom:1.5px solid #fed7aa;
    position:sticky; top:0; z-index:100;
    box-shadow:0 2px 16px rgba(249,115,22,0.08);
}
.rt-nav-inner {
    max-width:1200px; margin:0 auto; padding:0 28px;
    height:64px; display:flex; align-items:center; justify-content:space-between;
}

/* ── Hero ── */
.rt-hero {
    background:linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
    padding:60px 24px 100px;
    text-align:center;
    position:relative;
    overflow:hidden;
}
.rt-hero::before {
    content:'';
    position:absolute; inset:0;
    background:radial-gradient(circle at 30% 50%, rgba(249,115,22,0.15) 0%, transparent 60%),
               radial-gradient(circle at 70% 50%, rgba(249,115,22,0.1) 0%, transparent 60%);
    pointer-events:none;
}
.rt-hero h1 {
    font-family:'Playfair Display',serif;
    font-size:clamp(2rem,5vw,3rem); font-weight:900;
    color:white; margin:0 0 12px;
    position:relative;
}
.rt-hero p {
    color:rgba(255,255,255,0.7);
    font-size:1.05rem; margin:0 0 40px;
    position:relative;
}

/* ── Time slider card ── */
.slider-card {
    max-width:700px; margin:-60px auto 0;
    background:white; border-radius:24px;
    padding:36px 40px;
    box-shadow:0 20px 60px rgba(0,0,0,0.15);
    position:relative; z-index:10;
}
.slider-label {
    font-family:'Playfair Display',serif;
    font-size:1.1rem; font-weight:700; color:var(--charcoal);
    margin:0 0 24px; text-align:center;
}

/* ── Time display ── */
.time-display {
    text-align:center; margin-bottom:28px;
}
.time-big {
    font-family:'Playfair Display',serif;
    font-size:3.5rem; font-weight:900;
    color:var(--orange); line-height:1;
    display:block; margin-bottom:4px;
}
.time-sub {
    color:var(--gray); font-size:14px; font-weight:500;
}
.pages-estimate {
    display:inline-block;
    background:var(--orange-soft); border:1.5px solid #fed7aa;
    color:var(--orange); font-size:12px; font-weight:700;
    padding:4px 12px; border-radius:99px; margin-top:8px;
}

/* ── Slider ── */
.time-slider {
    -webkit-appearance:none; appearance:none;
    width:100%; height:6px;
    background:linear-gradient(to right, #f97316 0%, #f97316 var(--pct, 20%), #e5e7eb var(--pct, 20%), #e5e7eb 100%);
    border-radius:3px; outline:none; cursor:pointer;
    margin-bottom:12px;
}
.time-slider::-webkit-slider-thumb {
    -webkit-appearance:none; appearance:none;
    width:24px; height:24px; border-radius:50%;
    background:white; border:3px solid #f97316;
    cursor:pointer;
    box-shadow:0 2px 8px rgba(249,115,22,0.3);
    transition:transform 0.15s;
}
.time-slider::-webkit-slider-thumb:hover { transform:scale(1.2); }
.time-slider::-moz-range-thumb {
    width:24px; height:24px; border-radius:50%;
    background:white; border:3px solid #f97316;
    cursor:pointer; box-shadow:0 2px 8px rgba(249,115,22,0.3);
}
.slider-marks {
    display:flex; justify-content:space-between;
    font-size:11px; color:var(--gray); margin-bottom:28px;
}

/* ── Preset pills ── */
.preset-row {
    display:flex; flex-wrap:wrap; gap:8px; justify-content:center;
    margin-bottom:24px;
}
.preset-pill {
    display:inline-flex; align-items:center; gap:6px;
    padding:9px 18px; border-radius:99px;
    font-size:13px; font-weight:600;
    border:2px solid #e5e7eb; background:white;
    color:var(--gray); cursor:pointer;
    transition:all 0.2s; text-decoration:none;
}
.preset-pill:hover, .preset-pill.active {
    background:var(--orange); color:white;
    border-color:var(--orange);
    box-shadow:0 4px 16px rgba(249,115,22,0.25);
    transform:translateY(-1px);
}
.preset-pill .pill-desc {
    font-size:10px; opacity:0.75;
    display:block; font-weight:400;
}

/* ── Search button ── */
.find-btn {
    width:100%; background:var(--orange); color:white;
    border:none; border-radius:14px; padding:16px;
    font-size:16px; font-weight:700; cursor:pointer;
    font-family:'DM Sans',sans-serif;
    box-shadow:0 4px 20px rgba(249,115,22,0.3);
    transition:all 0.2s; display:flex;
    align-items:center; justify-content:center; gap:10px;
}
.find-btn:hover { background:var(--orange-dark); transform:translateY(-1px); }

/* ── Results section ── */
.results-wrap {
    max-width:1200px; margin:48px auto;
    padding:0 28px;
}
.results-header {
    display:flex; align-items:center; gap:16px;
    margin-bottom:32px; flex-wrap:wrap;
}
.results-title {
    font-family:'Playfair Display',serif;
    font-size:1.6rem; font-weight:700; color:var(--charcoal);
    margin:0;
}
.results-count {
    background:var(--orange); color:white;
    font-size:13px; font-weight:700;
    padding:4px 14px; border-radius:99px;
}
.results-grid {
    display:grid;
    grid-template-columns:repeat(auto-fill, minmax(165px, 1fr));
    gap:20px;
}

/* ── Book card ── */
.book-card {
    background:white; border-radius:var(--radius);
    overflow:hidden; text-decoration:none;
    box-shadow:0 2px 12px rgba(0,0,0,0.07);
    display:flex; flex-direction:column;
    transition:transform 0.25s, box-shadow 0.25s;
    position:relative;
}
.book-card:hover {
    transform:translateY(-6px);
    box-shadow:0 16px 40px rgba(249,115,22,0.18);
}
.book-cover {
    width:100%; height:220px;
    position:relative; overflow:hidden; flex-shrink:0;
}
.book-cover img {
    width:100%; height:100%; object-fit:cover;
    transition:transform 0.4s;
}
.book-card:hover .book-cover img { transform:scale(1.06); }
.cover-fallback {
    display:none; width:100%; height:100%;
    flex-direction:column; align-items:center; justify-content:center;
    background:linear-gradient(145deg,#f97316,#fb923c);
    padding:12px; text-align:center;
}
.cover-fallback span { font-size:32px; margin-bottom:8px; }
.cover-fallback p {
    color:white; font-size:11px; font-weight:700;
    line-height:1.4; margin:0;
    display:-webkit-box; -webkit-line-clamp:4; -webkit-box-orient:vertical; overflow:hidden;
}

/* ── Reading time badge on card ── */
.rt-badge {
    position:absolute; bottom:10px; left:0; right:0;
    background:rgba(26,26,46,0.82); backdrop-filter:blur(4px);
    color:white; font-size:11px; font-weight:700;
    padding:5px 10px; text-align:center;
    display:flex; align-items:center; justify-content:center; gap:5px;
}

/* ── Card info ── */
.card-info { padding:10px; flex-grow:1; display:flex; flex-direction:column; gap:3px; }
.card-title {
    font-weight:600; color:var(--charcoal); font-size:11px;
    line-height:1.4; margin:0; min-height:30px;
    display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
}
.card-author {
    color:var(--gray); font-size:10px; margin:0;
    white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
}
.card-rating { color:var(--orange); font-size:11px; margin:0; }
.card-btn {
    display:block; margin-top:auto; text-align:center;
    background:var(--orange); color:white;
    border-radius:8px; padding:7px 0;
    font-size:12px; font-weight:600; margin-top:6px;
}

/* ── No results ── */
.no-results {
    text-align:center; padding:80px 20px;
    background:white; border-radius:20px;
    border:2px dashed #fed7aa; grid-column:1/-1;
}

/* ── Stats bar ── */
.stats-bar {
    display:flex; gap:24px; flex-wrap:wrap;
    justify-content:center; margin-bottom:32px;
}
.stat-box {
    background:white; border-radius:14px;
    padding:16px 24px; text-align:center;
    box-shadow:0 4px 16px rgba(0,0,0,0.06);
    border:1.5px solid #f3f4f6;
    min-width:120px;
}
.stat-num {
    font-family:'Playfair Display',serif;
    font-size:1.8rem; font-weight:900;
    color:var(--orange); display:block;
}
.stat-lbl { font-size:12px; color:var(--gray); font-weight:500; }

/* ── Animations ── */
@keyframes fadeUp { from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);} }
.fade-up { animation:fadeUp 0.5s ease both; }

/* ── Footer ── */
footer {
    background:var(--charcoal); color:rgba(255,255,255,0.5);
    text-align:center; padding:28px; margin-top:40px; font-size:13px;
}
footer span { color:var(--orange); font-weight:700; }

@media(max-width:640px) {
    .slider-card { padding:24px 20px; margin:0 16px; margin-top:-40px; }
    .rt-hero { padding:48px 16px 80px; }
    .results-wrap { padding:0 16px; }
}
</style>

{{-- Navbar --}}
<nav class="rt-nav">
    <div class="rt-nav-inner">
        <a href="{{ route('books.index') }}"
           style="display:flex;align-items:center;gap:10px;text-decoration:none;">
            <span style="font-size:24px;">📚</span>
            <span style="font-family:'Playfair Display',serif;font-size:1.3rem;font-weight:900;color:#f97316;">BookHaven</span>
        </a>
        <div style="display:flex;gap:8px;align-items:center;">
            <a href="{{ route('books.index') }}"
               style="color:var(--gray);text-decoration:none;font-weight:500;font-size:14px;padding:7px 14px;border-radius:8px;"
               onmouseover="this.style.background='#fff7ed';this.style.color='#f97316';"
               onmouseout="this.style.background='transparent';this.style.color='var(--gray)';">
                ← Back to Books
            </a>
        </div>
    </div>
</nav>

{{-- Hero --}}
<div class="rt-hero">
    <div style="position:relative;">
        <div style="font-size:52px;margin-bottom:16px;">⏱️</div>
        <h1>How Long Do You Have?</h1>
        <p>We'll find the perfect book that fits your reading session.</p>
    </div>
</div>

{{-- Slider Card --}}
<div style="max-width:700px;margin:0 auto;padding:0 20px;">
    <div class="slider-card fade-up">
        <p class="slider-label">🎯 Set your reading time</p>

        {{-- Time Display --}}
        <div class="time-display">
            <span class="time-big" id="time-display">
                @if($minutes >= 60)
                    {{ floor($minutes/60) }}h{{ $minutes%60 > 0 ? ' '.($minutes%60).'m' : '' }}
                @else
                    {{ $minutes }}m
                @endif
            </span>
            <span class="time-sub">reading session</span>
            <div>
                <span class="pages-estimate" id="pages-estimate">
                    ~{{ round($minutes / 1.12) }} pages
                </span>
            </div>
        </div>

        {{-- Slider --}}
        <form action="{{ route('books.reading-time') }}" method="GET" id="rt-form">
            <input type="range"
                   class="time-slider"
                   id="time-slider"
                   name="minutes"
                   min="10" max="360" step="5"
                   value="{{ $minutes }}"
                   oninput="updateSlider(this.value)">

            <div class="slider-marks">
                <span>10m</span>
                <span>1h</span>
                <span>2h</span>
                <span>3h</span>
                <span>4h</span>
                <span>6h</span>
            </div>

            {{-- Preset Pills --}}
            <div class="preset-row">
                @foreach($presets as $mins => $preset)
                <button type="submit" name="minutes" value="{{ $mins }}"
                        class="preset-pill {{ $minutes == $mins ? 'active' : '' }}"
                        onclick="document.getElementById('time-slider').value={{ $mins }}; updateSlider({{ $mins }});">
                    <span>{{ $preset['emoji'] }} {{ $preset['label'] }}</span>
                    <span class="pill-desc">{{ $preset['desc'] }}</span>
                </button>
                @endforeach
            </div>

            <button type="submit" class="find-btn">
                <span style="font-size:20px;">🔍</span>
                Find Books for {{ $currentPreset['label'] }}
            </button>
        </form>
    </div>
</div>

{{-- Results --}}
@if($books->total() > 0 || request()->has('minutes'))
<div class="results-wrap">

    {{-- Stats --}}
    @if($books->total() > 0)
    <div class="stats-bar fade-up" style="margin-top:40px;">
        <div class="stat-box">
            <span class="stat-num">{{ $books->total() }}</span>
            <span class="stat-lbl">Books Found</span>
        </div>
        <div class="stat-box">
            <span class="stat-num">
                @if($minutes >= 60)
                    {{ floor($minutes/60) }}h{{ $minutes%60>0 ? ($minutes%60).'m' : '' }}
                @else
                    {{ $minutes }}m
                @endif
            </span>
            <span class="stat-lbl">Session Length</span>
        </div>
        <div class="stat-box">
            <span class="stat-num">~{{ round($minutes / 1.12) }}</span>
            <span class="stat-lbl">Pages</span>
        </div>
        <div class="stat-box">
            <span class="stat-num">{{ round($minutes * 250) }}</span>
            <span class="stat-lbl">Words</span>
        </div>
    </div>
    @endif

    {{-- Results Header --}}
    <div class="results-header fade-up">
        <h2 class="results-title">
            {{ $currentPreset['emoji'] }} Books for {{ $currentPreset['label'] }}
        </h2>
        @if($books->total() > 0)
        <span class="results-count">{{ $books->total() }} books</span>
        @endif
    </div>

    {{-- Grid --}}
    <div class="results-grid fade-up">
        @forelse($books as $book)
        @php
            $cover = null;
            if (!empty($book->cover_url))            $cover = $book->cover_url;
            elseif (!empty($book->google_cover_url)) $cover = $book->google_cover_url;
            elseif (!empty($book->isbn))             $cover = 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-L.jpg';
            elseif (!empty($book->olid))             $cover = 'https://covers.openlibrary.org/b/olid/'.$book->olid.'-L.jpg';

            $bookMinutes = $book->reading_minutes
                ?? ($book->num_pages > 0 ? round(($book->num_pages * 280) / 250) : null);

            $timeLabel = null;
            if ($bookMinutes) {
                if ($bookMinutes >= 60) {
                    $h = floor($bookMinutes / 60);
                    $m = $bookMinutes % 60;
                    $timeLabel = $h.'h'.($m > 0 ? ' '.$m.'m' : '');
                } else {
                    $timeLabel = $bookMinutes.'m';
                }
            }
        @endphp

        <a href="{{ route('books.show', $book->id) }}" class="book-card">
            <div class="book-cover">
                @if($cover)
                <img src="{{ $cover }}" alt="{{ $book->title }}" loading="lazy"
                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                @endif
                <div class="cover-fallback" style="display:{{ $cover?'none':'flex' }};">
                    <span>📖</span>
                    <p>{{ $book->title }}</p>
                </div>

                {{-- Reading time badge --}}
                @if($timeLabel)
                <div class="rt-badge">
                    ⏱ {{ $timeLabel }} read
                </div>
                @endif
            </div>

            <div class="card-info">
                <p class="card-title">{{ $book->title }}</p>
                <p class="card-author">{{ $book->authors }}</p>
                <p class="card-rating">
                    ⭐ {{ $book->average_rating > 0 ? number_format($book->average_rating,1) : 'N/A' }}
                    @if($book->num_pages > 0)
                    · {{ $book->num_pages }}p
                    @endif
                </p>
                <span class="card-btn">Details</span>
            </div>
        </a>
        @empty
        <div class="no-results">
            <span style="font-size:52px;display:block;margin-bottom:16px;">📭</span>
            <p style="font-family:'Playfair Display',serif;font-size:1.2rem;font-weight:700;color:var(--charcoal);margin:0 0 8px;">
                No books found for this time
            </p>
            <p style="color:var(--gray);font-size:14px;margin:0 0 20px;">
                Try a different time or fetch more books with page counts.
            </p>
            <a href="{{ route('books.index') }}"
               style="background:var(--orange);color:white;text-decoration:none;padding:12px 28px;border-radius:10px;font-weight:700;font-size:14px;">
                Browse All Books
            </a>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($books->hasPages())
    <div style="margin-top:32px;margin-bottom:40px;">
        {{ $books->links() }}
    </div>
    @endif

</div>
@endif

<footer>
    <p style="margin:0;">© {{ date('Y') }} <span>BookHaven</span> — Find your perfect read.</p>
</footer>

<script>
function updateSlider(val) {
    val = parseInt(val);

    // Update time display
    const display = document.getElementById('time-display');
    if (val >= 60) {
        const h = Math.floor(val / 60);
        const m = val % 60;
        display.textContent = h + 'h' + (m > 0 ? ' ' + m + 'm' : '');
    } else {
        display.textContent = val + 'm';
    }

    // Update pages estimate
    const pages = Math.round(val / 1.12);
    document.getElementById('pages-estimate').textContent = '~' + pages + ' pages';

    // Update slider gradient
    const slider = document.getElementById('time-slider');
    const pct = ((val - 10) / (360 - 10)) * 100;
    slider.style.setProperty('--pct', pct + '%');
    slider.style.background = `linear-gradient(to right, #f97316 0%, #f97316 ${pct}%, #e5e7eb ${pct}%, #e5e7eb 100%)`;

    // Update active preset pill
    document.querySelectorAll('.preset-pill').forEach(p => {
        p.classList.remove('active');
        if (parseInt(p.value) === val) p.classList.add('active');
    });
}

// Initialize slider on load
updateSlider({{ $minutes }});
</script>

@endsection
