<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApartmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    $locale = app()->getLocale();

    return [
        'id' => $this->id,
        'price_per_night' => $this->price_per_night,
        
        // منطق تبديل اللغة للحقول الثلاثة
        'govermenate' => $locale === 'ar' && $this->govermenate_ar ? $this->govermenate_ar : $this->govermenate,
        'city'        => $locale === 'ar' && $this->city_ar ? $this->city_ar : $this->city,
       
        'area' => $this->area,
        'floor_number' => $this->floor_number,
        'number_of_rooms' => $this->number_of_rooms,
          'main_image_url' => $this->main_image_path ? asset('storage/' . $this->main_image_path) : null,
        'status' => $this->status,
        'owner' => [
            'id' => $this->owner->id,
            'name' => $this->owner->first_name . ' ' . $this->owner->last_name,
        ],
        'average_rating' => round($this->ratings()->avg('rating'), 1),
        'total_ratings' => $this->ratings()->count(),
        'is_favorited' => $this->when(
            $request->user(),
            fn() => $request->user()->favorites()->where('apartment_id', $this->id)->exists(),
            false
        ),
    ];
}
}
