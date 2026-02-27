<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use App\Http\Resources\MessageResource;

class MessageController extends Controller
{
    // send a message in a conversation
    public function store(Request $request, Conversation $conversation)
    {
        $userId = $request->user()->id;

        if (!in_array($userId, [$conversation->user_one_id, $conversation->user_two_id])) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $userId,
            'content' => $validated['content'],
        ]);

        $conversation->touch();

        return response()->json($message, 201);
    }


    // optional: mark single message as read
    public function markAsRead(Request $request, Message $message)
    {
        $user = $request->user();

        $conversation = $message->conversation;
        if (!in_array($user->id, [$conversation->user_one_id, $conversation->user_two_id])) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        // only mark if receiver is current user (sender != user)
        if ($message->sender_id !== $user->id && ! $message->is_read) {
            $message->is_read = true;
            $message->read_at = now();
            $message->save();
        }

        return response()->json(['message' => 'Message marked as read.'], 200);
    }
}
