<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
  public function getNotifications(Request $request)
{
    app()->setLocale($request->header('Accept-Language', 'ar'));

    $user = Auth::user();
    
    $notifications = $user->notifications->map(function ($n) {
        $data = $n->data;
        $status = $data['status'] ?? '';
        $isUpdate = $data['is_update'] ?? false;
        $apartmentId = $data['apartment_id'] ?? null;
        $key = match ($status) {
            'user_welcome'       => 'notify_user_welcome',      // حالة الترحيب
            'apartment_approved' => 'notify_apartment_approved', // حالة قبول الشقة
            'approved'       => $isUpdate ? 'notify_update_approved' : 'notify_booking_approved',
            'rejected'       => $isUpdate ? 'notify_update_rejected' : 'notify_booking_rejected',
            'update_pending' => 'notify_update_pending',
            'cancelled'      => 'notify_cancelled',
            default          => 'notify_booking_approved', 
        };

        return [
            'id'           => $n->id,
            'booking_id'   => $data['booking_id'] ?? null,
            'apartment_id' => $apartmentId,
            'message'      => __("messages.$key", ['id' => $apartmentId]),
            'status'       => $status,
            'created_at'   => $n->created_at->format('Y-m-d H:i'),
            'is_read'      => $n->read_at !== null,
        ];
    });

    // تمييز كـ مقروء
    $user->unreadNotifications->markAsRead();

    return response()->json([
        'success' => true, 
        'notifications' => $notifications
    ]);
}}