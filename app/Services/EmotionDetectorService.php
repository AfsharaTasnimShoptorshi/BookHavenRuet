<?php

namespace App\Services;

class EmotionDetectorService
{
    protected array $emotionKeywords = [
        'Happy' => [
            'joy', 'joyful', 'happy', 'happiness', 'cheerful', 'cheer', 'delight', 'delightful',
            'uplifting', 'uplift', 'celebrate', 'celebration', 'laughter', 'laugh', 'laugh out loud',
            'comedy', 'comic', 'amusing', 'amuse', 'warm', 'wholesome', 'optimistic', 'optimism',
            'sunshine', 'smile', 'smiling', 'playful', 'playfulness', 'charming', 'charm',
            'heartwarming', 'feel good', 'feel-good', 'lighthearted', 'light-hearted', 'merry',
            'gleeful', 'bliss', 'blissful', 'elation', 'ecstatic', 'wonderful', 'delicious'
        ],
        'Sad' => [
            'grief', 'grieve', 'loss', 'lost', 'sorrow', 'sorrowful', 'tragedy', 'tragic', 'tragedies',
            'death', 'dying', 'die', 'dead', 'heartbreak', 'heartbroken', 'broken heart', 'tears', 'tear',
            'cry', 'crying', 'cried', 'mourning', 'mourn', 'despair', 'desperate', 'desperation',
            'depression', 'depressed', 'depressing', 'lonely', 'loneliness', 'solitude', 'solitary',
            'pain', 'painful', 'hurt', 'suffer', 'suffering', 'suffered', 'melancholy', 'melancholic',
            'devastating', 'devastated', 'devastation', 'broken', 'shattered', 'heartache', 'misery',
            'anguish', 'torment', 'anguished', 'forlorn', 'wistful', 'bittersweet', 'woe', 'woeful'
        ],
        'Romantic' => [
            'love', 'loving', 'loved', 'beloved', 'romance', 'romantic', 'romanticized', 'passion',
            'passionate', 'passionately', 'desire', 'desirable', 'desired', 'heart', 'hearts',
            'kiss', 'kissing', 'kissed', 'relationship', 'relationships', 'couple', 'couples', 'paired',
            'affection', 'affectionate', 'tender', 'tenderness', 'soulmate', 'soul mate', 'falling in love',
            'wedding', 'weddings', 'marriage', 'married', 'marry', 'beloved', 'attraction', 'attractive',
            'attracted', 'chemistry', 'intimate', 'intimacy', 'enchanting', 'enchanted', 'enchantment',
            'sweetheart', 'darling', 'devotion', 'devoted', 'adore', 'adoration', 'admire', 'admiration',
            'affinity', 'connection', 'connected', 'bond', 'bonded', 'yearning', 'yearn', 'longing', 'long for'
        ],
        'Thrilling' => [
            'thriller', 'thrilling', 'thrilled', 'thrill', 'suspense', 'suspenseful', 'suspect',
            'action', 'action-packed', 'adventure', 'adventurous', 'danger', 'dangerous', 'dangerously',
            'chase', 'chasing', 'chased', 'escape', 'escaped', 'escaping', 'explosive', 'explosively',
            'intense', 'intensity', 'intensely', 'gripping', 'grip', 'fast-paced', 'fast paced', 'pace',
            'adrenaline', 'adrenalin', 'tension', 'tense', 'tensely', 'conflict', 'conflicted',
            'battle', 'battlefield', 'fight', 'fighting', 'fought', 'war', 'warfare', 'warrior',
            'survival', 'survive', 'survivor', 'mission', 'missions', 'spy', 'spies', 'agent', 'agents',
            'heist', 'heists', 'race', 'racing', 'raced', 'urgent', 'urgency', 'urgent', 'breathtaking',
            'climactic', 'climax', 'edge of seat', 'unputdownable', 'page turner', 'riveting', 'riveted',
            'critical', 'critical moment', 'high stakes', 'stakes', 'peril', 'daring', 'bold'
        ],
        'Scary' => [
            'horror', 'horrific', 'horrifying', 'horrified', 'scary', 'scare', 'scariest', 'terrifying',
            'terrified', 'terrify', 'terror', 'terrorist', 'fear', 'fearful', 'feared', 'nightmare',
            'nightmarish', 'nightmares', 'ghost', 'ghostly', 'ghosts', 'haunted', 'haunt', 'haunting',
            'dark', 'darkness', 'darkly', 'evil', 'demon', 'demonic', 'devils', 'devil', 'devilish',
            'monster', 'monstrous', 'monsters', 'supernatural', 'paranormal', 'paranormal activity',
            'sinister', 'sinisterly', 'creepy', 'creepiness', 'creeping', 'creep', 'eerie', 'eerily',
            'spine-chilling', 'spine chilling', 'chilling', 'dread', 'dreadful', 'dreadfully',
            'macabre', 'blood', 'bloody', 'murder', 'murderous', 'murdered', 'murders', 'killer',
            'kill', 'killing', 'killed', 'psychological horror', 'psych horror', 'gothic', 'shadow',
            'shadowy', 'shadows', 'curse', 'cursed', 'cursing', 'witch', 'witches', 'witchcraft',
            'undead', 'zombie', 'zombies', 'possessed', 'possession', 'possessed', 'lurking', 'lurk',
            'menace', 'menacing', 'threatening', 'threat', 'desperate', 'desperation', 'ominous'
        ],
        'Motivational' => [
            'inspire', 'inspired', 'inspiring', 'inspiration', 'motivate', 'motivated', 'motivation',
            'success', 'successful', 'successfully', 'succeed', 'achievement', 'achieve', 'achieved',
            'overcome', 'overcoming', 'overcame', 'persevere', 'persevering', 'perseverance',
            'determination', 'determined', 'determine', 'courage', 'courageous', 'courageously',
            'strength', 'strong', 'strengthen', 'resilience', 'resilient', 'empower', 'empowered',
            'empowering', 'empowerment', 'growth', 'growing', 'grow', 'transform', 'transformation',
            'transformed', 'transforming', 'goal', 'goals', 'ambition', 'ambitious', 'dream', 'dreams',
            'dreaming', 'dreamed', 'leadership', 'leader', 'triumph', 'triumphal', 'triumphant',
            'self-help', 'self help', 'potential', 'realize potential', 'mindset', 'positive thinking',
            'positive', 'hope', 'hopeful', 'hopeless to hopeful', 'hero', 'heroic', 'heroine',
            'journey', 'journeys', 'uplifting', 'uplift', 'enlighten', 'enlightening', 'awakening',
            'awaken', 'breakthrough', 'break through', 'possibility', 'possible', 'possibility',
            'overcome obstacles', 'obstacle', 'challenge', 'challenging', 'conquer', 'victory'
        ],
        'Calm' => [
            'peaceful', 'peacefully', 'peace', 'tranquil', 'tranquility', 'tranquillity', 'serene',
            'serenity', 'serenely', 'meditate', 'meditation', 'meditating', 'meditative', 'mindful',
            'mindfulness', 'gentle', 'gently', 'gentleness', 'slow', 'slowly', 'slowness', 'quiet',
            'quietly', 'quietness', 'silence', 'silent', 'nature', 'natural', 'healing', 'heal',
            'healed', 'therapeutic', 'therapy', 'comfort', 'comfortable', 'comforting', 'cozy', 'cosy',
            'reflective', 'reflection', 'reflect', 'contemplative', 'contemplate', 'contemplation',
            'philosophical', 'philosophy', 'spiritual', 'spirituality', 'spirit', 'relaxing', 'relax',
            'relaxation', 'soothing', 'soothe', 'soothed', 'calm', 'calmly', 'calmness', 'tranquillity',
            'countryside', 'countryside', 'rural', 'garden', 'gardens', 'nature', 'natural', 'simplicity',
            'simple', 'simply', 'humble', 'humility', 'wholesome', 'wholeness', 'wellness', 'well-being',
            'zen', 'mindfulness', 'balance', 'balanced', 'harmony', 'harmonious', 'therapeutic'
        ],
        'Mysterious' => [
            'mystery', 'mysteries', 'mysterious', 'mysteriously', 'secret', 'secretive', 'secrets',
            'hidden', 'hide', 'hiding', 'unknown', 'unknowns', 'puzzle', 'puzzles', 'puzzling',
            'enigma', 'enigmatic', 'enigmatically', 'clue', 'clues', 'detective', 'detective story',
            'investigate', 'investigating', 'investigation', 'investigator', 'crime', 'crimes', 'criminal',
            'murder', 'murdered', 'murderer', 'murdering', 'conspiracy', 'conspiring', 'conspire',
            'plot', 'plots', 'plotting', 'twist', 'twists', 'twisted', 'revelation', 'reveal', 'revealed',
            'discover', 'discovering', 'discovery', 'discovered', 'uncover', 'uncovering', 'uncovered',
            'truth', 'truthful', 'truthfulness', 'lies', 'lie', 'lying', 'lied', 'deception', 'deceive',
            'deceitful', 'suspicion', 'suspect', 'suspicious', 'suspiciously', 'coded', 'code', 'cipher',
            'labyrinth', 'maze', 'maze-like', 'cryptic', 'unsolved', 'unsolvable', 'shadowy', 'shadowed',
            'intrigue', 'intrigued', 'intriguing', 'enigma', 'riddled', 'riddle', 'secrets', 'alchemy'
        ],
        'Nostalgic' => [
            'nostalgia', 'nostalgic', 'nostalgically', 'memory', 'memories', 'memorabilia',
            'past', 'yesterday', 'yesteryear', 'childhood', 'children', 'child', 'remember',
            'remembering', 'remembered', 'remembrance', 'history', 'historical', 'historically',
            'vintage', 'era', 'eras', 'decade', 'decades', 'old', 'older', 'oldest', 'ancient',
            'classic', 'classically', 'classical', 'tradition', 'traditional', 'traditionally',
            'roots', 'heritage', 'ancestral', 'ancestor', 'ancestors', 'ancestory', 'coming of age',
            'growing up', 'grow up', 'youth', 'youthful', 'hometown', 'homecoming', 'family history',
            'family', 'memoir', 'memoirs', 'reminisce', 'reminiscing', 'reminiscence', 'bittersweet',
            'longing', 'long', 'longed', 'for', 'simpler times', 'simple times', 'good old days',
            'golden age', 'good times', 'going back', 'flashback', 'looking back', 'retro', 'throwback',
            'treasured', 'treasure', 'cherished', 'cherish', 'timeless', 'time-honored', 'sacred'
        ],
        'Fun' => [
            'fun', 'funny', 'funnier', 'funniest', 'hilarious', 'hilariously', 'hilarity',
            'humor', 'humorous', 'humorously', 'comedy', 'comic', 'comically', 'joke', 'jokes',
            'joking', 'joked', 'laugh', 'laughing', 'laughed', 'laughter', 'laugh out loud', 'lol',
            'silly', 'silliness', 'sillier', 'silliest', 'quirky', 'quirkiness', 'whimsical',
            'whimsy', 'whimsically', 'absurd', 'absurdity', 'absurdities', 'absurdly', 'satire',
            'satirical', 'satirize', 'parody', 'parodied', 'parodying', 'witty', 'wittily', 'wit',
            'clever', 'cleverly', 'cleverness', 'playful', 'playfulness', 'playfully', 'entertaining',
            'entertain', 'entertained', 'entertainment', 'adventure', 'adventurous', 'excitement',
            'exciting', 'excited', 'excite', 'game', 'games', 'gaming', 'fantasy', 'fantasies',
            'fantastic', 'imagination', 'imaginative', 'imagine', 'imagining', 'imagined',
            'magical', 'magic', 'magician', 'fairy tale', 'fairytale', 'fable', 'cartoon',
            'caricature', 'comic', 'comics', 'lighthearted', 'light-hearted', 'cheerful', 'cheer',
            'giddy', 'gleeful', 'spirited', 'lively', 'animated', 'bouncy', 'zany', 'crazy', 'wild'
        ],
    ];

public function detect(?string $description, ?string $genre = null, ?string $title = null): ?string
    {
        if (empty($description) && empty($genre) && empty($title)) return null;

        $description = strtolower($description ?? '');
        $genre = strtolower($genre ?? '');
        $title = strtolower($title ?? '');

        // Weight: description (50%) > genre (30%) > title (20%)
        $text = $description . ' ' . str_repeat($genre, 1.5) . ' ' . str_repeat($title, 0.7);

        $scores = [];

        foreach ($this->emotionKeywords as $emotion => $keywords) {
            $score = 0;
            foreach ($keywords as $keyword) {
                $matches = $this->countWordMatches($text, $keyword);
                // Multi-word keywords get higher weight
                $wordCount = str_word_count($keyword);
                $weight = $wordCount > 1 ? $wordCount * 2 : $wordCount;
                $score += $matches * $weight;
            }
            if ($score > 0) {
                $scores[$emotion] = $score;
            }
        }

        if (empty($scores)) {
            // Try genre-only detection
            $emotionFromGenre = $this->detectByGenre($genre);
            if ($emotionFromGenre) {
                return $emotionFromGenre;
            }

            // Try title-only detection as last resort
            return $this->detectFromTitle($title);
        }

        // Return emotion with highest score
        arsort($scores);
        return array_key_first($scores);
    }

    /**
     * Count word matches using word boundaries
     */
    private function countWordMatches(string $text, string $keyword): int
    {
        // Escape special regex characters
        $escaped = preg_quote($keyword, '/');
        // Use word boundaries
        $pattern = '/\b' . $escaped . '\b/i';

        if (preg_match_all($pattern, $text, $matches)) {
            return count($matches[0]);
        }
        return 0;
    }

    /**
     * Fallback genre-based detection
     */
    private function detectByGenre(string $genre): ?string
    {
        $genreMap = [
            'romance' => 'Romantic',
            'romantic' => 'Romantic',
            'love' => 'Romantic',
            'thriller' => 'Thrilling',
            'suspense' => 'Thrilling',
            'mystery' => 'Mysterious',
            'detective' => 'Mysterious',
            'crime' => 'Mysterious',
            'horror' => 'Scary',
            'paranormal' => 'Scary',
            'supernatural' => 'Scary',
            'gothic' => 'Scary',
            'fantasy' => 'Fun',
            'adventure' => 'Thrilling',
            'action' => 'Thrilling',
            'science fiction' => 'Thrilling',
            'sci-fi' => 'Thrilling',
            'sci fi' => 'Thrilling',
            'self-help' => 'Motivational',
            'self help' => 'Motivational',
            'inspiration' => 'Motivational',
            'biography' => 'Nostalgic',
            'memoir' => 'Nostalgic',
            'history' => 'Nostalgic',
            'historical' => 'Nostalgic',
            'philosophy' => 'Calm',
            'spiritual' => 'Calm',
            'religion' => 'Calm',
            'meditation' => 'Calm',
            'classic' => 'Nostalgic',
            'comedy' => 'Fun',
            'humour' => 'Fun',
            'humor' => 'Fun',
            'young adult' => 'Fun',
            'ya' => 'Fun',
            'children' => 'Happy',
            'children fiction' => 'Happy',
            'family' => 'Happy',
            'drama' => 'Sad',
            'literary' => 'Sad',
            'psychological' => 'Scary',
        ];

        $genreLower = strtolower($genre);

        // Exact match first
        foreach ($genreMap as $key => $emotion) {
            if ($genreLower === $key) {
                return $emotion;
            }
        }

        // Substring match (longest first for better accuracy)
        uasort($genreMap, function($a, $b) {
            return strlen($b) - strlen($a);
        });

        foreach ($genreMap as $key => $emotion) {
            if (str_contains($genreLower, $key)) {
                return $emotion;
            }
        }

        return null;
    }

    /**
     * Detect emotion from book title as last resort
     */
    private function detectFromTitle(string $title): ?string
    {
        if (empty($title)) return null;

        $titleLower = strtolower($title);

        // Common patterns in titles - mapped emotion to keywords
        $titlePatterns = [
            'Romantic' => ['love', 'romance', 'heart', 'passion', 'beloved', 'forever', 'eternity'],
            'Scary' => ['dark', 'night', 'shadow', 'death', 'grave', 'haunted', 'terror', 'fear', 'evil'],
            'Mysterious' => ['murder', 'crime', 'detective', 'mystery', 'secret', 'hidden', 'unknown'],
            'Happy' => ['smile', 'happy', 'joy', 'laugh', 'light', 'bright', 'cheerful'],
            'Sad' => ['sad', 'grief', 'lost', 'broken', 'tears', 'sorrow', 'alone'],
            'Fun' => ['magic', 'wizard', 'spell', 'fantasy', 'dragon', 'adventure', 'quest'],
            'Thrilling' => ['war', 'battle', 'fight', 'survival', 'escape', 'thrilling', 'action', 'suspense'],
            'Calm' => ['peace', 'serenity', 'calm', 'meditation', 'zen', 'quiet', 'still'],
            'Motivational' => ['success', 'dream', 'goal', 'journey', 'quest', 'triumph', 'victory'],
            'Nostalgic' => ['memory', 'time', 'history', 'old', 'remember', 'past', 'vintage'],
        ];

        foreach ($titlePatterns as $emotion => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($titleLower, $keyword)) {
                    return $emotion;
                }
            }
        }

        return null;
    }
}
