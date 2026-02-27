<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\BookingResource;
use App\Notifications\BookingStatusNotification;

class OwnerController extends Controller
{

    
    public function approveBooking(Booking $booking)
    {
        // التحقق من الملكية
        if ($booking->apartment->user_id !== Auth::id()) {
            return response()->json(['message' => __('messages.not_apartment_owner')], 403);
        }
        
        // التحقق النهائي من التضارب
        $finalConflict = Booking::where('apartment_id', $booking->apartment_id)
            ->where('id', '!=', $booking->id)
            ->where('status', 'approved') 
            ->where(function ($query) use ($booking) {
                $query->where('start_date', '<=', $booking->end_date)
                      ->where('end_date', '>=', $booking->start_date);
            })
            ->exists();

        if ($finalConflict) {
            $booking->user->notify(new BookingStatusNotification($booking, false));
            return response()->json(['message' => __('messages.booking_final_conflict')], 409);
        }
        
        $booking->update(['status' => 'approved']);
        $booking->user->notify(new BookingStatusNotification($booking));
        return response()->json([
            'message' => __('messages.booking_approved'), 
            'booking' => $booking
        ], 200);
    }

    public function rejectBooking(Booking $booking)
    {
        if ($booking->apartment->user_id !== Auth::id()) {
            return response()->json(['message' => __('messages.unauthorized_action')], 403);
        }

        $booking->update(['status' => 'rejected']);
        $booking->user->notify(new BookingStatusNotification($booking, false));
        return response()->json([
            'message' => __('messages.booking_rejected'), 
            'booking' => $booking
        ], 200);
    }

    public function indexAllBookings(Request $request)
    {
        $ownerId = Auth::id();
        
        $bookings = Booking::whereHas('apartment', function ($q) use ($ownerId) {
            $q->where('user_id', $ownerId);
        })
        ->with(['apartment', 'user']) 
        ->orderBy('created_at', 'desc')
        ->get();

        return response()->json([
            'status' => 'success',
            'bookings' => BookingResource::collection($bookings),
            'message' => __('messages.all_bookings_retrieved')
        ], 200);
    }
    
    public function pendingBookings(Request $request)
    {
        $ownerId = Auth::id();
        
        $bookings = Booking::whereHas('apartment', function ($q) use ($ownerId) {
            $q->where('user_id', $ownerId);
        })
        ->where('status', 'pending') 
        ->with(['apartment', 'user'])
        ->orderBy('created_at', 'asc')
        ->get();

        return response()->json([
            'status' => 'success',
            'bookings' => BookingResource::collection($bookings),
            'message' => __('messages.pending_bookings_retrieved')
        ], 200);
    }

    public function approveUpdate(Booking $booking)
    {
        if (Auth::id() !== $booking->apartment->user_id || $booking->status !== 'update_pending') {
            return response()->json(['message' => __('messages.unauthorized_status')], 403);
        }

        $booking->start_date = $booking->requested_start_date;
        $booking->end_date = $booking->requested_end_date;
        $booking->payment_method = $booking->requested_payment_method;
        $booking->total_price = $booking->requested_total_price;

        $booking->status = 'approved';
        $booking->requested_start_date = $booking->requested_end_date = $booking->requested_payment_method = $booking->requested_total_price = null;
        $booking->save();

        $booking->user->notify(new BookingStatusNotification($booking, true));

        return response()->json(['message' => __('messages.update_approved')], 200);
    }

    public function rejectUpdate(Booking $booking)
    {
        if (Auth::id() !== $booking->apartment->user_id || $booking->status !== 'update_pending') {
            return response()->json(['message' => __('messages.unauthorized_status')], 403);
        }

        $booking->status = 'approved'; 
        $booking->requested_start_date = $booking->requested_end_date = $booking->requested_payment_method = $booking->requested_total_price = null;
        $booking->save();
        $booking->user->notify(new BookingStatusNotification($booking, true));

        return response()->json(['message' => __('messages.update_rejected')], 200);
    }
}