<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function store(Request $request, Conversation $conversation)
    {
        $userId = Auth::id();
        abort_unless(
            $conversation->buyer_id === $userId || $conversation->seller_id === $userId,
            403
        );

        $data = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $conversation->messages()->create([
            'sender_id' => $userId,
            'body' => $data['body'],
        ]);

        return back()->with('success', 'Message sent.');
    }
}
