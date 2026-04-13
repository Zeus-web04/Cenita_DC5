<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OfferController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $mySentOffers = Offer::query()
            ->with('listing:id,title,category,price,user_id')
            ->where('buyer_id', $userId)
            ->latest()
            ->get();

        $myReceivedOffers = Offer::query()
            ->with(['listing:id,title,category,price,user_id', 'buyer:id,name'])
            ->whereHas('listing', fn ($query) => $query->where('user_id', $userId))
            ->latest()
            ->get();

        return Inertia::render('Offers/Index', [
            'mySentOffers' => $mySentOffers,
            'myReceivedOffers' => $myReceivedOffers,
        ]);
    }

    public function store(Request $request, Listing $listing)
    {
        abort_if($listing->user_id === Auth::id(), 403);

        $data = $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        Offer::create([
            'listing_id' => $listing->id,
            'buyer_id' => Auth::id(),
            'amount' => $data['amount'],
            'status' => 'pending',
        ]);

        return back()->with('success', 'Offer submitted.');
    }

    public function accept(Offer $offer)
    {
        abort_if($offer->listing->user_id !== Auth::id(), 403);
        abort_if($offer->status !== 'pending', 422);

        DB::transaction(function () use ($offer) {
            $offer->update(['status' => 'accepted']);

            // Transfer ownership to the buyer once the offer is accepted.
            $offer->listing()->update([
                'user_id' => $offer->buyer_id,
            ]);

            Offer::query()
                ->where('listing_id', $offer->listing_id)
                ->where('id', '!=', $offer->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);
        });

        return back()->with('success', 'Offer accepted.');
    }

    public function reject(Offer $offer)
    {
        abort_if($offer->listing->user_id !== Auth::id(), 403);

        $offer->update(['status' => 'rejected']);

        return back()->with('success', 'Offer rejected.');
    }
}
