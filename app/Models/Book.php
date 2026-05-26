<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
   protected $guarded = [];

   /**
    * Get all users who have rated this book
  * public function ratings()
   *{
       *return $this->hasMany(BookUserRating::class);
   *}
    */


   /**
    * Get all user statuses for this book
    */
   public function userStatuses()
   {
       return $this->hasMany(UserBookStatus::class);
   }

   /**
    * Get users who have read this book
    */
   public function readByUsers()
   {
       return $this->belongsToMany(User::class, 'reading_lists')
                   ->where('status', 'read')
                   ->withPivot('status', 'read_at', 'notes')
                   ->withTimestamps();
   }

   /**
    * Get users who want to read this book
    */
   public function wantedByUsers()
   {
       return $this->belongsToMany(User::class, 'reading_lists')
                   ->where('status', 'want_to_read')
                   ->withPivot('status', 'read_at', 'notes')
                   ->withTimestamps();
   }
   public function ratings()
{
    return $this->hasMany(BookUserRating::class);
}

public function userRating()
{
    return $this->hasOne(BookUserRating::class)
                ->where('user_id', auth()->id());
}

}
