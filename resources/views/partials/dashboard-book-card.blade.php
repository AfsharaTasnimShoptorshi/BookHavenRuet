<a href="{{ route('books.show', $book->id) }}" class="book-card fade-in" style="text-decoration: none; color: inherit; display: block;">
    @php
        $cover = null;
        if (!empty($book->cover_url))            $cover = $book->cover_url;
        elseif (!empty($book->google_cover_url)) $cover = $book->google_cover_url;
        elseif (!empty($book->isbn))             $cover = 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-M.jpg';
        elseif (!empty($book->olid))             $cover = 'https://covers.openlibrary.org/b/olid/'.$book->olid.'-M.jpg';
    @endphp

    @if($status)
        <span class="book-status-badge">
            @if($status === 'read')
                ✅ Read
            @elseif($status === 'reading')
                📕 Reading
            @else
                🔖 WTR
            @endif
        </span>
    @endif

    <div class="book-cover">
        @if($cover)
            <img src="{{ $cover }}" alt="{{ $book->title }}"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        @endif
        <div style="display:{{ $cover?'none':'flex' }};" class="book-cover-fallback">📖</div>
    </div>

    <div class="book-info">
        <h3 class="book-title" title="{{ $book->title }}">{{ $book->title }}</h3>
        <p class="book-author" title="{{ $book->authors }}">{{ $book->authors }}</p>
        @if($book->average_rating > 0)
            <p class="book-rating">⭐ {{ number_format($book->average_rating, 1) }}</p>
        @endif
    </div>

    <div class="book-actions" onclick="event.preventDefault(); event.stopPropagation();">
        @if($status === 'reading')
            <button class="action-btn" onclick="markAsRead({{ $book->id }})">✅ Mark Read</button>
            <button class="action-btn secondary" onclick="removeBook({{ $book->id }})">Remove</button>
        @elseif($status === 'read')
            <button class="action-btn" onclick="window.location.href='{{ route('books.show', $book->id) }}'">View Details</button>
            <button class="action-btn secondary" onclick="removeBook({{ $book->id }})">Remove</button>
        @elseif($status === 'want_to_read')
            <button class="action-btn" onclick="markAsReading({{ $book->id }})">📕 Start Reading</button>
            <button class="action-btn secondary" onclick="removeBook({{ $book->id }})">Remove</button>
        @else
            <button class="action-btn" onclick="markAsReading({{ $book->id }})">📕 Start</button>
            <button class="action-btn secondary" onclick="addToWantToRead({{ $book->id }})">🔖 Want to Read</button>
        @endif
    </div>
</a>
