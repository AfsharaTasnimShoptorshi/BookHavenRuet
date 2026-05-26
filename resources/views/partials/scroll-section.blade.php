{{--
  FILE: resources/views/partials/scroll-section.blade.php
  NEW FILE — create this
--}}
<div style="margin-bottom:52px;" class="fade-up">
    <div class="section-head">
        <span style="font-size:22px;">{{ $emoji }}</span>
        <h2>{{ $title }}</h2>
        <div class="section-line"></div>
        @if($badge ?? null)
        <span class="section-badge"
              style="background:{{ $badgeColor }};color:white;">{{ $badge }}</span>
        @endif
    </div>
    <div class="scroll-section">
        <button class="arrow-btn left"  onclick="scrollRow('{{ $sectionId }}',-420)">❮</button>
        <button class="arrow-btn right" onclick="scrollRow('{{ $sectionId }}', 420)">❯</button>
        <div id="{{ $sectionId }}" class="scroll-row">
            @foreach($books as $index => $book)
            <div style="position:relative;flex-shrink:0;">

                {{-- Rank badge for Top Books --}}
                @if($showRank ?? false)
                <div class="rank-badge"
                     style="background:{{ $index===0?'#f59e0b':($index===1?'#9ca3af':($index===2?'#b45309':'#f97316')) }};">
                    {{ $index + 1 }}
                </div>
                @endif

                {{-- Fire badge for Trending --}}
                @if($showFire ?? false)
                <div class="trending-badge">🔥</div>
                @endif

                @include('partials.book-card', ['book' => $book])
            </div>
            @endforeach
        </div>
    </div>
</div>
