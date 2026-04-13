<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Listing;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ConversationController extends Controller
{
    /**
     * ✅ INBOX (NEW)
     * Show all conversations for logged-in user
     */
    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::where('buyer_id', $userId)
            ->orWhere('seller_id', $userId)
            ->with([
                'listing:id,title,price,image',
                'buyer:id,name',
                'seller:id,name',
                'messages' => function ($q) {
                    $q->latest()->limit(1);
                }
            ])
            ->latest()
            ->get()
            ->map(function ($conv) use ($userId) {

                $otherUser = $conv->buyer_id === $userId
                    ? $conv->seller
                    : $conv->buyer;

                return [
                    'id' => $conv->id,
                    'other_user' => $otherUser,
                    'listing' => $conv->listing,
                    // ✅ FIXED HERE
                    'last_message' => optional($conv->messages->first())->body,
                ];
            });

        return Inertia::render('Conversations/Inbox', [
            'conversations' => $conversations
        ]);
    }

    /**
     * ✅ CREATE / OPEN CONVERSATION
     */
    public function store(Listing $listing)
    {
        abort_if($listing->user_id === Auth::id(), 403);

        $conversation = Conversation::firstOrCreate(
            [
                'listing_id' => $listing->id,
                'buyer_id' => Auth::id(),
            ],
            [
                'seller_id' => $listing->user_id,
            ]
        );

        return redirect()->route('conversations.show', $conversation);
    }

    /**
     * ✅ SHOW SINGLE CHAT
     */
    public function show(Conversation $conversation)
    {
        $userId = Auth::id();

        abort_unless(
            $conversation->buyer_id === $userId ||
            $conversation->seller_id === $userId,
            403
        );

        $conversation->load([
            'listing:id,title,price,image',
            'buyer:id,name',
            'seller:id,name',
            'messages.sender:id,name',
        ]);

        return Inertia::render('Conversations/Show', [
            'conversation' => $conversation,
        ]);
    }
}
