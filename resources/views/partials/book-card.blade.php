{{--
  FILE: resources/views/partials/book-card.blade.php
  REPLACE entire file
--}}
@php
    $cover = null;
    if (!empty($book->cover_url))        $cover = $book->cover_url;
    elseif (!empty($book->google_cover_url)) $cover = $book->google_cover_url;
    elseif (!empty($book->isbn))         $cover = 'https://covers.openlibrary.org/b/isbn/'.$book->isbn.'-L.jpg';
    elseif (!empty($book->olid))         $cover = 'https://covers.openlibrary.org/b/olid/'.$book->olid.'-L.jpg';

    // Get emotion (either stored or detected via ML)
    $emotion = $book->detected_emotion ?? $book->emotion ?? null;
@endphp

<a href="{{ route('books.show', $book->id) }}" class="book-card" style="text-decoration:none;">

    {{-- Cover --}}
    <div class="book-cover-wrap">
        @if($cover)
        <img src="{{ $cover }}"
             alt="{{ $book->title }}"
             loading="lazy"
             onerror="
                const img=this; const tried=img.dataset.tried||'';
                if(!tried.includes('g')&&'{{ addslashes($book->google_cover_url??'') }}'){
                    img.dataset.tried=tried+'g';
                    img.src='{{ addslashes($book->google_cover_url??'') }}';
                } else if(!tried.includes('i')&&'{{ addslashes($book->isbn??'') }}'){
                    img.dataset.tried=tried+'i';
                    img.src='https://covers.openlibrary.org/b/isbn/{{ $book->isbn }}-L.jpg';
                } else if(!tried.includes('o')&&'{{ addslashes($book->olid??'') }}'){
                    img.dataset.tried=tried+'o';
                    img.src='https://covers.openlibrary.org/b/olid/{{ $book->olid }}-L.jpg';
                } else {
                    img.style.display='none';
                    document.getElementById('fb-{{ $book->id }}').style.display='flex';
                }
             ">
        @endif
        <div id="fb-{{ $book->id }}" class="cover-fallback"
             style="display:{{ $cover?'none':'flex' }};">
            <span>📖</span>
            <p>{{ $book->title }}</p>
        </div>

        {{-- Emotion Badge (ML-detected) - HIDDEN --}}
        {{-- Emotion badges disabled per user request --}}

        <!-- Hover Overlay -->
        <div class="book-hover-overlay">
            <div class="hover-content">
                <p class="hover-title">{{ $book->title }}</p>
                <p class="hover-author">by {{ $book->authors }}</p>
                @if(!empty($book->description))
                <p class="hover-description">{{ Illuminate\Support\Str::limit($book->description, 120, '...') }}</p>
                @else
                <p class="hover-description" style="color: #ccc; font-style: italic;">No description available</p>
                @endif
                @if($emotion)
                <p style="color: #fed7aa; font-size: 11px; margin-top: 8px; font-weight: 600;">
                    🎭 Mood: {{ $emotion }}
                </p>
                @endif
            </div>
        </div>
    </div>

    {{-- Info --}}
    <div class="book-info">
        <p class="book-title">{{ $book->title }}</p>
        <p class="book-author">{{ $book->authors }}</p>
        <p class="book-rating">
            ⭐ {{ $book->average_rating > 0 ? number_format($book->average_rating,1) : 'N/A' }}
        </p>
        {{-- Emotion text hidden per user request --}}
        <span class="book-details-btn">Details</span>
    </div>

</a>
