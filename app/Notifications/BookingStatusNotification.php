<?php
namespace App\Notifications;

use Illuminate\Notifications\Notification;

class BookingStatusNotification extends Notification
{
    protected $booking;
    protected $isUpdate;
    protected $extraData; // أضفنا هذا الحقل للحالات التي لا يوجد فيها حجز

    public function __construct($booking = null, $isUpdate = false, $extraData = [])
    {
        $this->booking = $booking;
        $this->isUpdate = $isUpdate;
        $this->extraData = $extraData;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        // إذا كان هناك حجز نأخذ بياناته، وإذا لا نأخذ من البيانات الإضافية
        return [
            'booking_id'   => $this->booking ? $this->booking->id : null,
            'apartment_id' => $this->booking ? $this->booking->apartment_id : ($this->extraData['apartment_id'] ?? null),
            'status'       => $this->booking ? $this->booking->status : ($this->extraData['status'] ?? ''), 
            'is_update'    => $this->isUpdate,
        ];
    }
}