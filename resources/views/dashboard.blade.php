@extends('layouts.app')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap');

:root {
    --orange: #f97316;
    --orange-dark: #ea580c;
    --orange-soft: #fff7ed;
    --cream: #fffbf5;
    --charcoal: #1a1a2e;
    --gray: #6b7280;
    --light-gray: #f3f4f6;
}

* {
    box-sizing: border-box;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: linear-gradient(135deg, var(--cream) 0%, #fef3c7 100%);
    margin: 0;
}

/* ── DASHBOARD HEADER ── */
.dashboard-header {
    background: white;
    border-bottom: 2px solid #fed7aa;
    padding: 24px;
    box-shadow: 0 2px 16px rgba(249, 115, 22, 0.08);
    position: sticky;
    top: 0;
    z-index: 50;
}

.dashboard-header-inner {
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.dashboard-title {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 900;
    color: var(--charcoal);
    margin: 0;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 8px 16px;
    background: var(--light-gray);
    border-radius: 10px;
}

.user-info-name {
    font-weight: 600;
    color: var(--charcoal);
    font-size: 14px;
}

/* ── MAIN CONTAINER ── */
.dashboard-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 40px 24px;
}

/* ── STATS GRID ── */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    border: 1px solid var(--light-gray);
    text-align: center;
    transition: all 0.3s ease;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 32px rgba(249, 115, 22, 0.12);
    border-color: #fed7aa;
}

.stat-label {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    color: var(--gray);
    text-transform: uppercase;
    margin-bottom: 8px;
}

.stat-value {
    font-size: 2.5rem;
    font-weight: 900;
    color: var(--orange);
    margin: 0;
}

.stat-sublabel {
    font-size: 12px;
    color: var(--gray);
    margin-top: 8px;
}

/* ── SECTION HEADER ── */
.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    margin-top: 40px;
}

.section-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--charcoal);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.section-emoji {
    font-size: 1.8rem;
}

/* ── BOOK SCROLL CONTAINER ── */
.books-scroll {
    display: flex;
    gap: 16px;
    overflow-x: auto;
    padding: 8px 4px 20px;
    scrollbar-width: none;
    scroll-behavior: smooth;
}

.books-scroll::-webkit-scrollbar {
    display: none;
}

/* ── BOOK CARD ── */
.book-card {
    flex: 0 0 160px;
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
    cursor: pointer;
    display: flex;
    flex-direction: column;
}

.book-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 32px rgba(249, 115, 22, 0.2);
}

.book-cover {
    width: 100%;
    height: 220px;
    overflow: hidden;
    background: linear-gradient(135deg, #f97316, #fb923c);
    display: flex;
    align-items: center;
    justify-content: center;
}

.book-cover img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.book-cover-fallback {
    font-size: 48px;
}

.book-info {
    padding: 16px;
}

.book-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--charcoal);
    margin: 0 0 8px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-author {
    font-size: 11px;
    color: var(--gray);
    margin: 0 0 10px;
    line-height: 1.3;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.book-rating {
    font-size: 12px;
    font-weight: 600;
    color: var(--orange);
    margin: 0;
}

.book-status-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    background: var(--orange);
    color: white;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
    text-transform: uppercase;
}

.book-actions {
    display: none;
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(26, 26, 46, 0.95);
    padding: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    animation: slideUp 0.3s ease;
}

.book-card:hover .book-actions {
    display: flex;
}

@keyframes slideUp {
    from {
        transform: translateY(20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.action-btn {
    background: var(--orange);
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    font-family: 'DM Sans', sans-serif;
}

.action-btn:hover {
    background: var(--orange-dark);
    transform: scale(1.05);
}

.action-btn.secondary {
    background: white;
    color: var(--charcoal);
    border: 1px solid #e5e7eb;
}

.action-btn.secondary:hover {
    background: var(--light-gray);
}

/* ── EMPTY STATE ── */
.empty-state {
    text-align: center;
    padding: 60px 24px;
    background: white;
    border-radius: 16px;
    border: 2px dashed #fed7aa;
}

.empty-state-emoji {
    font-size: 3rem;
    margin-bottom: 16px;
}

.empty-state-text {
    color: var(--gray);
    font-size: 15px;
    margin-bottom: 20px;
}

.empty-state-btn {
    background: var(--orange);
    color: white;
    text-decoration: none;
    padding: 12px 32px;
    border-radius: 10px;
    font-weight: 600;
    display: inline-block;
    transition: all 0.2s;
}

.empty-state-btn:hover {
    background: var(--orange-dark);
    transform: translateY(-2px);
}

/* ── ACTIVITY FEED ── */
.activity-feed {
    background: white;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
    border: 1px solid var(--light-gray);
    margin-bottom: 40px;
}

.activity-item {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 16px;
    border-bottom: 1px solid var(--light-gray);
    transition: all 0.2s;
}

.activity-item:last-child {
    border-bottom: none;
}

.activity-item:hover {
    background: var(--cream);
    border-radius: 8px;
}

.activity-icon {
    font-size: 24px;
    flex-shrink: 0;
}

.activity-content {
    flex: 1;
}

.activity-title {
    font-weight: 600;
    color: var(--charcoal);
    margin: 0 0 4px;
    font-size: 14px;
}

.activity-time {
    font-size: 12px;
    color: var(--gray);
    margin: 0;
}

/* ── LOADING STATE ── */
.loading {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

/* ── RESPONSIVE ── */
@media (max-width: 768px) {
    .dashboard-header-inner {
        flex-direction: column;
        gap: 16px;
        align-items: flex-start;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .section-title {
        font-size: 1.2rem;
    }

    .book-card {
        flex: 0 0 140px;
    }

    .dashboard-container {
        padding: 24px 16px;
    }
}

/* ── FADE IN ANIMATION ── */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in {
    animation: fadeIn 0.5s ease both;
}
</style>

<div class="dashboard-header">
    <div class="dashboard-header-inner">
        <h1 class="dashboard-title">📚 My Reading Dashboard</h1>
        <div class="user-info">
            <span style="font-size: 20px;">👤</span>
            <div>
                <div class="user-info-name">{{ Auth::user()->name }}</div>
                <div style="font-size: 11px; color: var(--gray);">Welcome back!</div>
            </div>
        </div>
    </div>
</div>

<div class="dashboard-container">

    {{-- ── STATISTICS CARDS ── --}}
    <div class="stats-grid fade-in">
        <div class="stat-card">
            <div class="stat-label">📖 Books Read</div>
            <p class="stat-value" id="total-read">{{ $stats['total_read'] }}</p>
            <div class="stat-sublabel">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">📕 Currently Reading</div>
            <p class="stat-value" id="currently-reading">{{ $stats['currently_reading'] }}</p>
            <div class="stat-sublabel">In Progress</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">🔖 Want to Read</div>
            <p class="stat-value" id="want-to-read">{{ $stats['want_to_read'] }}</p>
            <div class="stat-sublabel">Bookmarked</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">⭐ Average Rating</div>
            <p class="stat-value" id="avg-rating">{{ $stats['avg_rating'] ? number_format($stats['avg_rating'], 1) : '0' }}</p>
            <div class="stat-sublabel">from {{ $stats['total_ratings'] }} ratings</div>
        </div>
    </div>

    {{-- ── CURRENTLY READING ── --}}
    @if($readingBooks->count() > 0)
    <div class="fade-in">
        <div class="section-header">
            <h2 class="section-title">
                <span class="section-emoji">📕</span>
                Currently Reading
            </h2>
        </div>
        <div class="books-scroll">
            @foreach($readingBooks as $book)
                @include('partials.dashboard-book-card', [
                    'book' => $book,
                    'status' => 'reading',
                    'userStatus' => $book->pivot
                ])
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── BOOKS READ ── --}}
    <div class="fade-in">
        <div class="section-header">
            <h2 class="section-title">
                <span class="section-emoji">✅</span>
                Books You've Read
            </h2>
        </div>
        @if($readBooks->count() > 0)
            <div class="books-scroll">
                @foreach($readBooks as $book)
                    @include('partials.dashboard-book-card', [
                        'book' => $book,
                        'status' => 'read',
                        'userStatus' => $book->pivot
                    ])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-emoji">📚</div>
                <p class="empty-state-text">No books marked as read yet. Start exploring!</p>
                <a href="{{ route('books.index') }}" class="empty-state-btn">Browse Books</a>
            </div>
        @endif
    </div>

    {{-- ── WANT TO READ ── --}}
    <div class="fade-in">
        <div class="section-header">
            <h2 class="section-title">
                <span class="section-emoji">🔖</span>
                Want to Read
            </h2>
        </div>
        @if($wantToReadBooks->count() > 0)
            <div class="books-scroll">
                @foreach($wantToReadBooks as $book)
                    @include('partials.dashboard-book-card', [
                        'book' => $book,
                        'status' => 'want_to_read',
                        'userStatus' => $book->pivot
                    ])
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-emoji">🔖</div>
                <p class="empty-state-text">You haven't added any books to your reading list.</p>
                <a href="{{ route('books.index') }}" class="empty-state-btn">Discover Books</a>
            </div>
        @endif
    </div>

    {{-- ── RECOMMENDATIONS ── --}}
    @if($recommendedBooks->count() > 0)
    <div class="fade-in">
        <div class="section-header">
            <h2 class="section-title">
                <span class="section-emoji">✨</span>
                Recommended for You
            </h2>
        </div>
        <div class="books-scroll">
            @foreach($recommendedBooks as $book)
                @include('partials.dashboard-book-card', [
                    'book' => $book,
                    'status' => null,
                    'userStatus' => null
                ])
            @endforeach
        </div>
    </div>
    @endif

    {{-- ── ACTIVITY FEED ── --}}
    @if($recentActivity->count() > 0)
    <div class="fade-in">
        <div class="section-header">
            <h2 class="section-title">
                <span class="section-emoji">⚡</span>
                Recent Activity
            </h2>
        </div>
        <div class="activity-feed" id="activity-feed">
            @foreach($recentActivity as $activity)
                <div class="activity-item">
                    <div class="activity-icon">
                        @if($activity->status === 'read')
                            ✅
                        @elseif($activity->status === 'reading')
                            📕
                        @else
                            🔖
                        @endif
                    </div>
                    <div class="activity-content">
                        <p class="activity-title">
                            {{ $activity->book->title }}
                            <span style="color: var(--orange); font-weight: 600; text-transform: capitalize;">
                                • {{ str_replace('_', ' ', $activity->status) }}
                            </span>
                        </p>
                        <p class="activity-time">{{ $activity->updated_at->diffForHumans() }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

<script>
// Real-time dashboard data update
function updateDashboardStats() {
    fetch('{{ route("dashboard.data") }}')
        .then(response => response.json())
        .then(data => {
            // Update stat cards
            document.getElementById('total-read').textContent = data.stats.total_read;
            document.getElementById('currently-reading').textContent = data.stats.currently_reading;
            document.getElementById('want-to-read').textContent = data.stats.want_to_read;
            document.getElementById('avg-rating').textContent = data.stats.avg_rating;
        })
        .catch(error => console.log('Update check: ', error));
}

// Book card action handlers
function markAsReading(bookId) {
    fetch(`/dashboard/book/${bookId}/reading`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateDashboardStats();
            showNotification(data.message);
            setTimeout(() => location.reload(), 500);
        }
    });
}

function markAsRead(bookId) {
    fetch(`/dashboard/book/${bookId}/read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateDashboardStats();
            showNotification(data.message);
            setTimeout(() => location.reload(), 500);
        }
    });
}

function addToWantToRead(bookId) {
    fetch(`/dashboard/book/${bookId}/want-to-read`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateDashboardStats();
            showNotification(data.message);
            setTimeout(() => location.reload(), 500);
        }
    });
}

function removeBook(bookId) {
    if (confirm('Are you sure you want to remove this book?')) {
        fetch(`/dashboard/book/${bookId}/remove`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateDashboardStats();
                showNotification(data.message);
                setTimeout(() => location.reload(), 500);
            }
        });
    }
}

function showNotification(message) {
    const notification = document.createElement('div');
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #f97316;
        color: white;
        padding: 16px 24px;
        border-radius: 10px;
        font-weight: 600;
        box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        z-index: 1000;
        animation: slideInRight 0.3s ease;
    `;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

// Auto-update stats every 30 seconds
setInterval(updateDashboardStats, 30000);
</script>

@endsection
