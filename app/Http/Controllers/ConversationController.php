<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\ConversationResource;
use Illuminate\Validation\ValidationException;

class ConversationController extends Controller
{
    // list all conversations for current user
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $conversations = Conversation::where('user_one_id', $userId)
            ->orWhere('user_two_id', $userId)
            ->with(['userOne', 'userTwo'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return ConversationResource::collection($conversations);
    }

    // create or return existing conversation between the auth user and other_user_id
    public function store(Request $request)
    {
        $request->validate([
            'other_user_id' => 'required|exists:users,id',
        ]);

        $authId = $request->user()->id;
        $otherId = (int)$request->other_user_id;

        if ($authId === $otherId) {
            throw ValidationException::withMessages(['other_user_id' => ['Cannot create conversation with yourself.']]);
        }

        // canonical ordering: smaller id => user_one
        $userOne = min($authId, $otherId);
        $userTwo = max($authId, $otherId);

        $conversation = Conversation::firstOrCreate([
            'user_one_id' => $userOne,
            'user_two_id' => $userTwo,
        ]);

        $conversation->load(['userOne', 'userTwo']);

        return new ConversationResource($conversation);
    }

    // fetch paginated messages for a conversation (and optionally mark them read)
    public function messages(Request $request, Conversation $conversation)
    {
        $user = $request->user();
        // ensure user participates
        if (!in_array($user->id, [$conversation->user_one_id, $conversation->user_two_id])) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $perPage = (int)$request->query('per_page', 20);

        $messages = $conversation->messages()->with('sender')->paginate($perPage);

        // optional: mark unread messages as read when fetching (only those where sender != user)
        if ($request->query('mark_read', 'false') === 'true') {
            $conversation->messages()
                ->where('is_read', false)
                ->where('sender_id', '!=', $user->id)
                ->update(['is_read' => true, 'read_at' => now()]);
        }

      return response()->json([
    'success' => true,
    'messages' => \App\Http\Resources\MessageResource::collection($messages->items()), // نأخذ العناصر فقط بدون التغليف التلقائي
]);
    }

    // mark all messages in conversation as read for current user
    public function markRead(Request $request, Conversation $conversation)
    {
        $user = $request->user();
        if (!in_array($user->id, [$conversation->user_one_id, $conversation->user_two_id])) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $conversation->messages()
            ->where('is_read', false)
            ->where('sender_id', '!=', $user->id)
            ->update(['is_read' => true, 'read_at' => now()]);

        return response()->json(['message' => 'Marked as read.'], 200);
    }
}
