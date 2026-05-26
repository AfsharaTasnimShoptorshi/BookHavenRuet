<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
 use App\Models\BookUserRating;
class BookRatingController extends Controller
{


public function rate(Request $request, $bookId)
{
    $request->validate(['rating'=>'required|numeric|min:1|max:5']);

    BookUserRating::updateOrCreate(
        [
            'user_id' => Auth::id()  ,// returns the logged-in user ID
            'book_id' => $bookId
        ],
        ['rating' => $request->rating]
    );

    return back()->with('success', 'Rating saved!');
}
}
