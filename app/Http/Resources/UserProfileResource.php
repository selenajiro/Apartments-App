<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserProfileResource extends JsonResource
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
            'status' => $this->status,
            'is_admin' => (bool) $this->is_admin, 
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'full_name' => $this->first_name . ' ' . $this->last_name, // حقل مساعد
            'birth_date' => $this->birth_date, 
            'personal_photo_url' => $this->personal_photo ? asset('storage/' . $this->personal_photo) : null,
            // 'id_photo_url' => $this->id_photo ? asset('storage/' . $this->id_photo) : null, // اختياري إذا أردتِ عرضه
        ];
    }
}
