<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Listing;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ListingController extends Controller
{
    private function canManageListing(Listing $listing): bool
    {
        $user = Auth::user();

        return $user && ($listing->user_id === $user->id || $user->isAdmin());
    }

    public function index(Request $request)
    {
        $query = Listing::query()
            ->with('user:id,name')
            ->whereIn('category', ['motors', 'cars']);

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($builder) use ($search) {
                $builder->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category') && in_array($request->string('category')->toString(), ['motors', 'cars'], true)) {
            $query->where('category', $request->string('category')->toString());
        }

        return Inertia::render('Listings/Index', [
            'listings' => $query->latest()->get(),
            'filters' => $request->only('search', 'category'),
        ]);
    }

    // 🔥 NEW EXPLORE FUNCTION (ADD THIS)
    public function explore()
    {
        return Inertia::render('Categories', [
            'recent' => Listing::latest()->take(6)->get(),

            // If you don't have 'views' column yet, this will fallback safely
            'popular' => Listing::query()
                ->when(
                    \Schema::hasColumn('listings', 'views'),
                    fn ($q) => $q->orderBy('views', 'desc'),
                    fn ($q) => $q->latest()
                )
                ->take(6)
                ->get(),

            'budget' => Listing::orderBy('price', 'asc')->take(6)->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Listings/Create');
    }

    public function show(Listing $listing)
    {
        $listing->load('user:id,name,email');
        $user = Auth::user();
        $isFavorited = false;
        $conversationId = null;
        $myOffers = [];
        $receivedOffers = [];

        if ($user) {
            $isFavorited = Favorite::query()
                ->where('user_id', $user->id)
                ->where('listing_id', $listing->id)
                ->exists();

            if ($listing->user_id !== $user->id) {
                $conversation = Conversation::query()
                    ->where('listing_id', $listing->id)
                    ->where('buyer_id', $user->id)
                    ->first();
                $conversationId = $conversation?->id;

                $myOffers = Offer::query()
                    ->where('listing_id', $listing->id)
                    ->where('buyer_id', $user->id)
                    ->latest()
                    ->get();
            } else {
                $receivedOffers = Offer::query()
                    ->with('buyer:id,name')
                    ->where('listing_id', $listing->id)
                    ->latest()
                    ->get();
            }
        }

        $relatedListings = Listing::query()
            ->with('user:id,name')
            ->where('id', '!=', $listing->id)
            ->whereIn('category', ['motors', 'cars'])
            ->latest()
            ->limit(4)
            ->get();

        return Inertia::render('Listings/Show', [
            'listing' => $listing,
            'relatedListings' => $relatedListings,
            'isFavorited' => $isFavorited,
            'conversationId' => $conversationId,
            'myOffers' => $myOffers,
            'receivedOffers' => $receivedOffers,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:motors,cars',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('listings', 'public');
        }

        $data['user_id'] = Auth::id();

        Listing::create($data);

        return redirect()->route('listings.index')
            ->with('success', 'Listing created successfully!');
    }

    public function edit(Listing $listing)
    {
        abort_if(!$this->canManageListing($listing), 403);

        return Inertia::render('Listings/Edit', [
            'listing' => $listing,
        ]);
    }

    public function update(Request $request, Listing $listing)
    {
        abort_if(!$this->canManageListing($listing), 403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|in:motors,cars',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('listings', 'public');
        }

        $listing->update($data);

        return redirect()->route('listings.index')
            ->with('success', 'Listing updated!');
    }

    public function destroy(Listing $listing)
    {
        abort_if(!$this->canManageListing($listing), 403);

        $listing->delete();

        return back()->with('success', 'Listing deleted!');
    }
}
