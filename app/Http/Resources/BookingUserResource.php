<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingUserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mobile_number' => $this->mobile_number,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'personal_photo_url' => $this->personal_photo ? asset('storage/' . $this->personal_photo) : null,
            // يمكنك إضافة الاسم الكامل كحقل إضافي لراحة الفرونت إيند
            'full_name' => $this->first_name . ' ' . $this->last_name,
        ];
    }
}