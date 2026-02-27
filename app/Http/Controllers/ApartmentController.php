<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Booking;
use App\Models\Rating;
use App\Http\Resources\ApartmentResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApartmentController extends Controller
{
    public function index(Request $request)
    {
        // التحقق من بيانات الفلترة - جعلنا الحقول النصية "sometimes" لمرونة البحث
        $request->validate([
            'govermenate'     => 'sometimes|nullable|string|max:255',
            'city'            => 'sometimes|nullable|string|max:255',
            'min_price'       => 'sometimes|numeric|min:0',
            'max_price'       => 'sometimes|numeric|min:0',
            'area_min'        => 'sometimes|integer|min:0',
            'area_max'        => 'sometimes|integer|min:0',
            'floor_number'    => 'sometimes|integer',
            'number_of_rooms' => 'sometimes|integer|min:1',
        ]);

        $filters = $request->only([
            'govermenate', 'city', 'min_price', 'max_price',
            'area_min', 'area_max', 'floor_number', 'number_of_rooms',
        ]);

        // جلب الشقق المعتمدة فقط مع تطبيق الفلترة الذكية (عربي/إنجليزي)
        $apartments = Apartment::where('status', 'approved')
            ->filter($filters)
            ->latest()
            ->get();

        return ApartmentResource::collection($apartments);
    }

    public function show(Apartment $apartment)
    {
        if ($apartment->status !== 'approved') {
            return response()->json(['message' => __('messages.apartment_not_available')], 404);
        }
        return new ApartmentResource($apartment);
    }

    public function store(Request $request)
    {
        $request->validate([
            'price_per_night' => 'required|numeric|min:1',
            'govermenate'     => 'required|string|max:255',
            'govermenate_ar'  => 'nullable|string|max:255', // حقل اختياري للعربي
            'city'            => 'required|string|max:255',
            'city_ar'         => 'nullable|string|max:255', // حقل اختياري للعربي
            'area'            => 'nullable|integer',
            'floor_number'    => 'nullable|integer',
            'number_of_rooms' => 'required|integer|min:1',
            'main_image'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = $request->file('main_image')->store('apartment_images', 'public');

        // إنشاء الشقة مع معالجة ذكية للغات
        $apartment = Apartment::create([
            'user_id'         => Auth::id(),
            'price_per_night' => $request->price_per_night,
            'area'            => $request->area,
            'floor_number'    => $request->floor_number,
            'number_of_rooms' => $request->number_of_rooms,
            'main_image_path' => $imagePath,
            'status'          => 'pending',

            // المنطق الذي ناقشناه: إذا لم يرسل الفرونت إيند العربي، نضع القيمة الأساسية
            'govermenate'    => $request->govermenate,
            'govermenate_ar' => $request->govermenate_ar ?? $request->govermenate,
            
            'city'           => $request->city,
            'city_ar'        => $request->city_ar ?? $request->city,
            
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => __('messages.apartment_submitted'),
            'apartment' => $apartment
        ], 201);
    }

    public function rate(Request $request, Apartment $apartment)
    {
        $userId = Auth::id();

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
        ]);

        // التأكد من أن المستخدم حجز هذه الشقة سابقاً ليحق له التقييم
        $hasBooked = Booking::where('user_id', $userId)
            ->where('apartment_id', $apartment->id)
            ->whereIn('status', ['approved', 'cancelled'])
            ->exists();

        if (!$hasBooked) {
            return response()->json([
                'message' => __('messages.rate_only_booked')
            ], 403);
        }

        // منع التقييم المكرر
        $alreadyRated = Rating::where('user_id', $userId)
            ->where('apartment_id', $apartment->id)
            ->exists();

        if ($alreadyRated) {
            return response()->json([
                'message' => __('messages.already_rated')
            ], 409);
        }

        $rating = Rating::create([
            'user_id'      => $userId,
            'apartment_id' => $apartment->id,
            'rating'       => $request->rating,
        ]);

        return response()->json([
            'message' => __('messages.rating_success'),
            'rating'  => $rating,
        ], 201);
    }
}