<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerMessageController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        
        // 1. Get list of unique users who have chatted with this seller
        $conversationPartners = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->get()
            ->map(function ($msg) use ($userId) {
                return $msg->sender_id == $userId ? $msg->receiver_id : $msg->sender_id;
            })
            ->unique();

        $conversations = User::whereIn('id', $conversationPartners)->get();

        // 2. Load messages for the selected conversation
        $activeChat = null;
        $messages = [];

        if ($request->has('user_id')) {
            $otherUserId = $request->get('user_id');
            $activeChat = User::find($otherUserId);

            // Fetch chat history between logged-in user and selected user
            $messages = Message::where(function($q) use ($userId, $otherUserId) {
                $q->where('sender_id', $userId)->where('receiver_id', $otherUserId);
            })->orWhere(function($q) use ($userId, $otherUserId) {
                $q->where('sender_id', $otherUserId)->where('receiver_id', $userId);
            })->orderBy('created_at', 'asc')->get();
        }

        return view('seller.messages', compact('conversations', 'activeChat', 'messages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string'
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message
        ]);

        return redirect()->route('seller.messages', ['user_id' => $request->receiver_id]);
    }
}