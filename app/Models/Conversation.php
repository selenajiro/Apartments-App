<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    public function userOne()
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo()
    {
        return $this->belongsTo(User::class, 'user_two_id');
    }

    // helper to get the other participant given a user id
    public function otherUser($userId)
    {
        return $this->user_one_id === $userId ? $this->userTwo : $this->userOne;
    }

    // unread messages count for a user
    public function unreadCountFor($userId)
    {
        return $this->messages()->where('is_read', false)
            ->where('sender_id', '!=', $userId)
            ->count();
    }

    // last message
    public function lastMessage()
    {
        return $this->messages()->latest()->first();
    }
}
