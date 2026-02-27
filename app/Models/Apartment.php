<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
 use Illuminate\Support\Facades\Storage;
class Apartment extends Model
{
   
    use HasFactory;
    protected $guarded = [];

    
protected function mainImagePath(): \Illuminate\Database\Eloquent\Casts\Attribute
{
    return \Illuminate\Database\Eloquent\Casts\Attribute::make(
        get: fn ($value) => $value ? asset('storage/' . $value) : null, );
}


    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings()
    {
    return $this->hasMany(Booking::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }


  public function scopeFilter($query, array $filters = [])
{
    // 1. الفلترة حسب المحافظة (تبحث في الاسم العربي والإنجليزي)
    $query->when(!empty($filters['govermenate']), function ($q) use ($filters) {
        $val = $filters['govermenate'];
        $q->where(function ($sub) use ($val) {
            $sub->where('govermenate', 'like', '%' . $val . '%')
                ->orWhere('govermenate_ar', 'like', '%' . $val . '%');
        });
    });

    // 2. الفلترة حسب المدينة (تبحث في الاسم العربي والإنجليزي)
    $query->when(!empty($filters['city']), function ($q) use ($filters) {
        $val = $filters['city'];
        $q->where(function ($sub) use ($val) {
            $sub->where('city', 'like', '%' . $val . '%')
                ->orWhere('city_ar', 'like', '%' . $val . '%');
        });
    });

    // 4. الفلترة حسب السعر الأدنى
    $query->when(isset($filters['min_price']) && $filters['min_price'] !== '', function ($q) use ($filters) {
        $q->where('price_per_night', '>=', $filters['min_price']);
    });

    // 5. الفلترة حسب السعر الأعلى
    $query->when(isset($filters['max_price']) && $filters['max_price'] !== '', function ($q) use ($filters) {
        $q->where('price_per_night', '<=', $filters['max_price']);
    });

    // 6. الفلترة حسب المساحة الأدنى
    $query->when(isset($filters['area_min']) && $filters['area_min'] !== '', function ($q) use ($filters) {
        $q->where('area', '>=', $filters['area_min']);
    });

    // 7. الفلترة حسب المساحة الأعلى
    $query->when(isset($filters['area_max']) && $filters['area_max'] !== '', function ($q) use ($filters) {
        $q->where('area', '<=', $filters['area_max']);
    });

    // 8. الفلترة حسب رقم الطابق
    $query->when(isset($filters['floor_number']) && $filters['floor_number'] !== '', function ($q) use ($filters) {
        $q->where('floor_number', $filters['floor_number']);
    });

    // 9. الفلترة حسب عدد الغرف
    $query->when(isset($filters['number_of_rooms']) && $filters['number_of_rooms'] !== '', function ($q) use ($filters) {
        $q->where('number_of_rooms', $filters['number_of_rooms']);
    });

    return $query;
}
}
