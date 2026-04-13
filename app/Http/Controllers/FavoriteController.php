<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function store(Listing $listing)
    {
        Favorite::firstOrCreate([
            'user_id' => Auth::id(),
            'listing_id' => $listing->id,
        ]);

        return back()->with('success', 'Added to favorites.');
    }

    public function destroy(Listing $listing)
    {
        Favorite::query()
            ->where('user_id', Auth::id())
            ->where('listing_id', $listing->id)
            ->delete();

        return back()->with('success', 'Removed from favorites.');
    }
}
