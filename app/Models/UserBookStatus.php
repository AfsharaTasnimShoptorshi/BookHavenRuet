<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserBookStatus extends Model
{
    use HasFactory;

    protected $table = 'reading_lists';

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'read_at',
        'notes',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user that owns this status
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book for this status
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
