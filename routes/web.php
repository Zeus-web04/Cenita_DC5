<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\ListingController;
use App\Models\Listing;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Landing page
Route::get('/', function () {
    if (!Schema::hasTable('listings')) {
        return Inertia::render('Landing', [
            'featuredListings' => [],
            'latestListings' => [],
        ]);
    }

    return Inertia::render('Landing', [
        'featuredListings' => Listing::query()
            ->with('user:id,name')
            ->whereIn('category', ['motors', 'cars'])
            ->latest()
            ->limit(6)
            ->get(),

        'latestListings' => Listing::query()
            ->with('user:id,name')
            ->whereIn('category', ['motors', 'cars'])
            ->latest()
            ->limit(8)
            ->get(),
    ]);
});

Route::get('/explore', [ListingController::class, 'explore'])->name('explore');

Route::get('/categories', function () {
    return Inertia::render('Categories');
})->name('categories');

Route::get('/about', function () {
    return Inertia::render('About');
})->name('about');

// Public listings
Route::get('/listings', [ListingController::class, 'index'])->name('listings.index');


/*
|--------------------------------------------------------------------------
| Protected Routes (Auth Required)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Listings CRUD
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', [ListingController::class, 'destroy'])->name('listings.destroy');

    // Favorites
    Route::post('/listings/{listing}/favorite', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/listings/{listing}/favorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

    // Offers
    Route::get('/my-offers', [OfferController::class, 'index'])->name('offers.index');
    Route::post('/listings/{listing}/offers', [OfferController::class, 'store'])->name('offers.store');
    Route::post('/offers/{offer}/accept', [OfferController::class, 'accept'])->name('offers.accept');
    Route::post('/offers/{offer}/reject', [OfferController::class, 'reject'])->name('offers.reject');

    // Conversations & Messages
    Route::post('/listings/{listing}/conversations', [ConversationController::class, 'store'])
        ->name('conversations.store');

    // ✅ INBOX (ADDED - THIS IS WHAT YOU WERE MISSING)
    Route::get('/conversations', [ConversationController::class, 'index'])
        ->name('conversations.index');

    // Show chat
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])
        ->name('conversations.show');

    // Send message
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])
        ->name('messages.store');
});


/*
|--------------------------------------------------------------------------
| Single Listing (KEEP LAST)
|--------------------------------------------------------------------------
*/

Route::get('/listings/{listing}', [ListingController::class, 'show'])
    ->name('listings.show');


/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    $user = request()->user();

    $marketRecentCount = Schema::hasTable('listings')
        ? Listing::query()->whereDate('created_at', now()->toDateString())->count()
        : 0;

    return Inertia::render('Dashboard', [
        'myListingsCount' => $user->listings()->count(),
        'myRecentListings' => $user->listings()->latest()->limit(5)->get(),
        'marketRecentCount' => $marketRecentCount,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
