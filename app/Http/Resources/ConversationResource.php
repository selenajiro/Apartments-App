<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $user = $request->user();
        $other = $this->otherUser($user->id);

        $last = $this->messages()->latest()->first();

        return [
            'id' => $this->id,
            'participant' => [
                'id' => $other->id,
                'first_name' => $other->first_name,
                'last_name' => $other->last_name,
                'personal_photo' => $other->personal_photo ? asset('storage/' . $other->personal_photo) : null,
            ],
            'last_message' => $last ? [
                'id' => $last->id,
                'sender_id' => $last->sender_id,
                'content' => $last->content,
                'created_at' => $last->created_at->format('Y-m-d H:i:s'),
            ] : null,
            'unread_count' => $this->unreadCountFor($user->id),
            'updated_at' => $this->updated_at->format('Y-m-d H:i:s'),
        ];
    }
}
