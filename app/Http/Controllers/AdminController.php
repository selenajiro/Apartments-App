<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Apartment;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function pendingUsers()
    {
        $users = User::where('status', 'pending')->get();
        return response()->json($users);
    }

    public function approveUser(Request $request, User $user)
    {
        $user->status = 'approved';
        $user->save();

        $user->notify(new \App\Notifications\BookingStatusNotification(null, false, ['status' => 'user_welcome']));
        // استخدام الترجمة هنا
        return response()->json(['message' => __('messages.user_approved'), 'user' => $user]);
    }

    public function rejectUser(Request $request, User $user)
    {
        $user->status = 'rejected';
        $user->save();
        // استخدام الترجمة هنا
        return response()->json(['message' => __('messages.user_rejected'), 'user' => $user]);
    }

    public function allUsers()
    {
        return response()->json(User::all());
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        // استخدام الترجمة هنا
        return response()->json(['message' => __('messages.user_deleted')]);
    }

    public function pendingApartments()
    {
        return response()->json(Apartment::where('status', 'pending')->get());
    }

    public function approveApartment(Apartment $apartment)
    {
        $apartment->status = 'approved';
        $apartment->save();
        if($apartment->owner) {
        $apartment->owner->notify(new \App\Notifications\BookingStatusNotification(null, false, [
            'status' => 'apartment_approved',
            'apartment_id' => $apartment->id
        ]));
    }
        // استخدام الترجمة هنا
        return response()->json(['message' => __('messages.apartment_approved'), 'apartment' => $apartment]);
    }

    public function rejectApartment(Apartment $apartment)
    {
        $apartment->status = 'rejected';
        $apartment->save();
        // استخدام الترجمة هنا
        return response()->json(['message' => __('messages.apartment_rejected'), 'apartment' => $apartment]);
    }
}