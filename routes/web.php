<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/data', [DashboardController::class, 'getDashboardData'])->name('dashboard.data');

    // Book status routes
    Route::post('/dashboard/book/{bookId}/want-to-read', [DashboardController::class, 'addToWantToRead'])->name('dashboard.want-to-read');
    Route::post('/dashboard/book/{bookId}/reading', [DashboardController::class, 'markAsReading'])->name('dashboard.reading');
    Route::post('/dashboard/book/{bookId}/read', [DashboardController::class, 'markAsRead'])->name('dashboard.read');
    Route::post('/dashboard/book/{bookId}/remove', [DashboardController::class, 'removeBook'])->name('dashboard.remove');
    Route::post('/dashboard/book/{bookId}/notes', [DashboardController::class, 'updateNotes'])->name('dashboard.notes');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::post('/books/{book}/save-description', [BookController::class, 'saveDescription']);
Route::get('/reading-time', [BookController::class, 'readingTime'])->name('books.reading-time');

Route::middleware('auth')->group(function () {
    Route::post('/books/{book}/rate', [BookController::class, 'rate'])->name('books.rate');
    Route::post('/reading-list/{book}', [BookController::class, 'updateReadingList'])->name('reading-list.update');
});

require __DIR__.'/auth.php';

