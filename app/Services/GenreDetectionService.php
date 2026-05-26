<?php

namespace App\Services;

class GenreDetectionService
{
    /**
     * Main detection method - analyzes description and title for genre
     */
    public function detect(?string $title = null, ?string $description = null): ?string
    {
        if (empty($title) && empty($description)) {
            return null;
        }

        // Priority: description > title
        if (!empty($description)) {
            $detected = $this->detectFromDescription($description);
            if ($detected) return $detected;
        }

        if (!empty($title)) {
            $detected = $this->detectFromTitle($title);
            if ($detected) return $detected;
        }

        return null;
    }

    /**
     * Detect genre from description using keyword matching
     */
    private function detectFromDescription(string $description): ?string
    {
        if (empty($description)) return null;

        $descLower = strtolower($description);

        // Genre patterns with keywords
        $genrePatterns = [
            'Fantasy' => ['wizard', 'magic', 'enchantment', 'spell', 'dragon', 'fantasy world', 'magical realm', 'elves', 'mythical', 'curse', 'sorcery', 'fantasy adventure'],
            'Science Fiction' => ['future', 'sci-fi', 'spacecraft', 'alien', 'space', 'robot', 'android', 'dystopian', 'futuristic', 'quantum', 'cyber', 'intergalactic'],
            'Romance' => ['love', 'romance', 'heart', 'passion', 'beloved', 'couple', 'relationship', 'wedding', 'sweetheart', 'affection', 'intimate', 'chemistry'],
            'Mystery' => ['mystery', 'detective', 'investigation', 'clue', 'secret', 'hidden truth', 'solve', 'suspect', 'case', 'unknown', 'puzzle'],
            'Thriller' => ['thriller', 'suspense', 'danger', 'threat', 'plot twist', 'shocking', 'edge', 'tension', 'adrenaline', 'intense'],
            'Horror' => ['horror', 'scary', 'frightening', 'haunted', 'supernatural', 'evil', 'terror', 'undead', 'ghost', 'curse', 'dark', 'sinister'],
            'Adventure' => ['adventure', 'journey', 'quest', 'exploration', 'expedition', 'discovery', 'travel', 'treasure', 'perilous', 'danger'],
            'Biography' => ['biography', 'memoir', 'life story', 'autobiographical', 'based on true events', 'real life', 'historical account', 'personal story'],
            'Self Help' => ['self help', 'self-help', 'motivation', 'improve', 'success', 'guide', 'tips', 'techniques', 'personal development', 'transformation'],
            'Young Adult' => ['young adult', 'teen', 'teenage', 'coming of age', 'coming-of-age', 'adolescent', 'youth', 'high school'],
            'Classic' => ['classic', 'timeless', '19th century', '1800s', 'literature', 'literary'],
            'Psychology' => ['psychology', 'mind', 'mental', 'behavior', 'psycho', 'therapeutic', 'psychiatric', 'emotions', 'thoughts'],
            'History' => ['history', 'historical', 'historical fiction', 'past', 'century', 'era', 'age', 'period', 'ancient'],
        ];

        foreach ($genrePatterns as $genre => $keywords) {
            foreach ($keywords as $keyword) {
                if ($this->countWordMatches($descLower, $keyword) > 0) {
                    return $genre;
                }
            }
        }

        return null;
    }

    /**
     * Detect genre from title
     */
    private function detectFromTitle(string $title): ?string
    {
        if (empty($title)) return null;

        $titleLower = strtolower($title);

        // Genre patterns in titles - emotion to keywords
        $titlePatterns = [
            'Fantasy' => ['wizard', 'magic', 'dragon', 'fantasy', 'enchanted', 'spell', 'kingdom'],
            'Science Fiction' => ['space', 'alien', 'future', 'robot', 'cyber', 'sci-fi', 'star', 'galaxy'],
            'Romance' => ['love', 'heart', 'romance', 'passion', 'bride', 'beloved'],
            'Mystery' => ['mystery', 'detective', 'secret', 'hidden'],
            'Thriller' => ['thriller', 'danger', 'suspense', 'dark', 'night'],
            'Horror' => ['horror', 'haunted', 'ghost', 'evil', 'curse'],
            'Adventure' => ['adventure', 'quest', 'journey', 'explorer', 'treasure'],
            'Young Adult' => ['teen', 'young adult', 'high school'],
            'History' => ['history', 'historical', 'war', 'age', 'era'],
        ];

        foreach ($titlePatterns as $genre => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($titleLower, $keyword)) {
                    return $genre;
                }
            }
        }

        return null;
    }

    /**
     * Count word matches using word boundaries
     */
    private function countWordMatches(string $text, string $keyword): int
    {
        $pattern = '/\b' . preg_quote($keyword, '/') . '\b/i';
        $matches = preg_match_all($pattern, $text);
        return $matches ? $matches : 0;
    }
}
