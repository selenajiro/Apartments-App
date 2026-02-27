<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\BookingResource;
use App\Notifications\BookingStatusNotification;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'apartment_id' => 'required|exists:apartments,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'payment_method' => 'required|in:cash,credit_card',
        ]);

        $apartmentId = $data['apartment_id'];
        $startDate = $data['start_date'];
        $endDate = $data['end_date'];

        $this->checkBookingConflict($apartmentId, $startDate, $endDate);
        $totalPrice = $this->calculateTotalPrice($apartmentId, $startDate, $endDate);

        $booking = Booking::create(array_merge($data, [
            'user_id' => Auth::id(),
            'status' => 'pending',
            'total_price' => $totalPrice,
        ]));

        $numberOfNights = $this->calculateNumberOfNights($startDate, $endDate, false);

        return response()->json([
            'status' => 'success',
            // تمرير المتغيرات للترجمة
            'message' => __('messages.booking_placed', ['nights' => $numberOfNights, 'price' => $totalPrice]),
            'booking' => $booking
        ], 201);
    }

    private function checkBookingConflict(string $apartmentId, string $startDate, string $endDate)
    {
        $conflict = Booking::where('apartment_id', $apartmentId)
            ->where('status', 'approved')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start_date', '<=', $endDate)
                      ->where('end_date', '>=', $startDate);
            })->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'dates' => [__('messages.booking_conflict')],
            ])->status(409);
        }
    }

    private function calculateNumberOfNights(string $startDate, string $endDate, bool $throwException = true): int
    {
        $start = new \DateTime($startDate);
        $end = new \DateTime($endDate);
        $interval = $start->diff($end);
        $numberOfNights = $interval->days;

        if ($throwException && $numberOfNights == 0) {
            throw ValidationException::withMessages([
                'end_date' => [__('messages.one_night_min')],
            ]);
        }
        return $numberOfNights;
    }

    private function calculateTotalPrice(string $apartmentId, string $startDate, string $endDate): float
    {
        $numberOfNights = $this->calculateNumberOfNights($startDate, $endDate, true);
        $apartment = Apartment::find($apartmentId);
        $totalPrice = $apartment->price_per_night * $numberOfNights;

        if ($totalPrice <= 0) {
            throw ValidationException::withMessages([
                'total_price' => [__('messages.invalid_price')],
            ]);
        }
        return (float) $totalPrice;
    }

    public function cancel(Booking $booking)
    {
        if (Auth::id() !== $booking->user_id) {
            return response()->json(['message' => __('messages.unauthorized_action')], 403);
        }

        if (in_array($booking->status, ['cancelled', 'rejected'])) {
            return response()->json(['message' => __('messages.cannot_cancel', ['status' => $booking->status])], 400);
        }

        $booking->status = 'cancelled';
        $booking->save();
        $booking->user->notify(new BookingStatusNotification($booking, false));

        return response()->json(['message' => __('messages.cancel_success')], 200);
    }

    public function requestUpdate(Request $request, Booking $booking)
    {
        if (Auth::id() !== $booking->user_id || $booking->status !== 'approved') {
            return response()->json(['message' => __('messages.action_not_allowed')], 403);
        }

        $request->validate([
            'requested_start_date' => 'sometimes|date|after_or_equal:today',
            'requested_end_date' => 'sometimes|date|after:requested_start_date',
            'requested_payment_method' => 'sometimes|in:cash,credit_card',
        ]);

        $newStartDate = $request->input('requested_start_date') ?? $booking->start_date;
        $newEndDate = $request->input('requested_end_date') ?? $booking->end_date;
        $newPaymentMethod = $request->input('requested_payment_method') ?? $booking->payment_method;

        $this->checkUpdateConflict($booking, $newStartDate, $newEndDate);
        $newTotalPrice = $this->calculateTotalPrice($booking->apartment_id, $newStartDate, $newEndDate);

        $booking->fill([
            'requested_start_date' => $newStartDate,
            'requested_end_date' => $newEndDate,
            'requested_payment_method' => $newPaymentMethod,
            'requested_total_price' => $newTotalPrice,
            'status' => 'update_pending',
        ])->save();

        $booking->user->notify(new BookingStatusNotification($booking, true));
        return response()->json(['message' => __('messages.update_request_sent')], 200);
    }

    private function checkUpdateConflict(Booking $currentBooking, string $startDate, string $endDate)
    {
        $conflict = Booking::where('apartment_id', $currentBooking->apartment_id)
            ->where('status', 'approved')
            ->where('id', '!=', $currentBooking->id)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->where('start_date', '<=', $endDate)
                      ->where('end_date', '>=', $startDate);
            })->exists();

        if ($conflict) {
            throw ValidationException::withMessages(['dates' => [__('messages.update_conflict')]])->status(409);
        }
    }

    public function myBookings(Request $request)
    {
        $userId = $request->user()->id;
        $bookings = Booking::where('user_id', $userId)
            ->with(['apartment', 'user'])
            ->orderBy('start_date', 'desc')
            ->get();

        return BookingResource::collection($bookings);
    }
}