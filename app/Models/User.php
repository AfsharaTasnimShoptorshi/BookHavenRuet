<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get books the user has read
     */
    public function readBooks()
    {
        return $this->belongsToMany(Book::class, 'reading_lists')
                    ->where('status', 'read')
                    ->withPivot('status', 'read_at', 'notes')
                    ->withTimestamps()
                    ->orderByPivot('read_at', 'desc');
    }

    /**
     * Get books the user is currently reading
     */
    public function readingBooks()
    {
        return $this->belongsToMany(Book::class, 'reading_lists')
                    ->where('status', 'reading')
                    ->withPivot('status', 'read_at', 'notes')
                    ->withTimestamps()
                    ->orderByPivot('updated_at', 'desc');
    }

    /**
     * Get books the user wants to read
     */
    public function wantToReadBooks()
    {
        return $this->belongsToMany(Book::class, 'reading_lists')
                    ->where('status', 'want_to_read')
                    ->withPivot('status', 'read_at', 'notes')
                    ->withTimestamps()
                    ->orderByPivot('created_at', 'desc');
    }

    /**
     * Get all book statuses
     */
    public function bookStatuses()
    {
        return $this->hasMany(UserBookStatus::class);
    }

    /**
     * Get all ratings by this user
     */
    public function ratings()
    {
        return $this->hasMany(BookUserRating::class);
    }


    /**
     * Get recommended books based on user preferences
     */
    public function getRecommendedBooks($limit = 8)
    {
        // Get genres and emotions from read books
        $userGenres = $this->readBooks()
            ->where('genre', '!=', null)
            ->pluck('genre')
            ->flatten()
            ->unique()
            ->take(3);

        $userEmotions = $this->readBooks()
            ->where('emotion', '!=', null)
            ->pluck('emotion')
            ->unique()
            ->take(3);

        // Find similar books
        $query = Book::query();

        if ($userGenres->count() > 0) {
            $query->where(function ($q) use ($userGenres) {
                foreach ($userGenres as $genre) {
                    $q->orWhere('genre', 'like', "%{$genre}%");
                }
            });
        }

        if ($userEmotions->count() > 0) {
            $query->orWhere(function ($q) use ($userEmotions) {
                foreach ($userEmotions as $emotion) {
                    $q->orWhere('emotion', $emotion);
                }
            });
        }

        // Exclude books user has already read or added to want to read
        $userBookIds = $this->bookStatuses()->pluck('book_id');

        return $query->whereNotIn('id', $userBookIds)
                    ->orderBy('average_rating', 'desc')
                    ->limit($limit)
                    ->get();
    }
    public function bookRatings()
{
    return $this->hasMany(BookUserRating::class);
}

public function ratedBooks()
{
    return $this->belongsToMany(Book::class, 'book_user_ratings')
                ->withPivot('rating', 'review')
                ->withTimestamps();
}
}
