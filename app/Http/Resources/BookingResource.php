<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // جلب اللغة الحالية من التطبيق
        $locale = app()->getLocale();

        // تجهيز بيانات الشقة مع دعم الترجمة والحقول الجديدة
        $apartmentData = [
            'id' => $this->apartment->id,
            'price_per_night' => $this->apartment->price_per_night,
            'area' => $this->apartment->area,
            'number_of_rooms' => $this->apartment->number_of_rooms,
            'main_image_url' => $this->apartment->main_image_path ? asset('storage/' . $this->apartment->main_image_path) : null,
            
            // منطق تبديل اللغة للحقول النصية
            'govermenate' => $locale === 'ar' && $this->apartment->govermenate_ar ? $this->apartment->govermenate_ar : $this->apartment->govermenate,
            'city'        => $locale === 'ar' && $this->apartment->city_ar ? $this->apartment->city_ar : $this->apartment->city,
            'address'     => $locale === 'ar' && $this->apartment->address_ar ? $this->apartment->address_ar : $this->apartment->address,
        ];

        return [
            // بيانات الحجز الأساسية
            'id' => $this->id,
            // تأكدي أن الحقول start_date و end_date مضافة في الـ $casts في الموديل كـ date أو datetime
            'start_date' => $this->start_date ? $this->start_date->format('Y-m-d') : null, 
            'end_date' => $this->end_date ? $this->end_date->format('Y-m-d') : null,
            'status' => $this->status,
            'total_price' => $this->total_price,
            'payment_method' => $this->payment_method,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            
            // البيانات المتعلقة بالطلب (في حال وجود تحديث معلق)
            'requested_start_date' => $this->requested_start_date,
            'requested_end_date' => $this->requested_end_date,
            'requested_total_price' => $this->requested_total_price,

            'user' => new UserProfileResource($this->whenLoaded('user')),
            'apartment' => $apartmentData,
        ];
    }
}

