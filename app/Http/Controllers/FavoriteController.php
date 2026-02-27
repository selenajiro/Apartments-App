<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    // List current user's favorites
    public function index(Request $request)
    {
        $user = $request->user();

        // eager load apartment relations used in ApartmentResource to avoid N+1
        $apartments = $user->favorites()->with(['owner'])->latest()->get();

        return response()->json([
            'status' => 'success',
            'message' => __('messages.fav_retrieved'),
            'favorites' => \App\Http\Resources\ApartmentResource::collection($apartments),
        ], 200);
    }

    // Add apartment to favorites
    public function store(Request $request, Apartment $apartment)
    {
        $user = $request->user();

        // prevent users favoriting their own apartments? (optional)
        // if ($apartment->user_id === $user->id) {
        //     return response()->json(['message' => 'You cannot favorite your own apartment.'], 403);
        // }

        // check already favorited
        $exists = $user->favorites()->where('apartment_id', $apartment->id)->exists();
        if ($exists) {
          return response()->json(['message' => __('messages.already_in_fav')], 409);
        }

        $user->favorites()->attach($apartment->id);

      return response()->json(['message' => __('messages.added_to_fav')], 201);
    }

    // Remove apartment from favorites
    public function destroy(Request $request, Apartment $apartment)
    {
        $user = $request->user();

        $exists = $user->favorites()->where('apartment_id', $apartment->id)->exists();
        if (! $exists) {
          return response()->json(['message' => __('messages.not_in_fav')], 404);
        }

        $user->favorites()->detach($apartment->id);

       return response()->json(['message' => __('messages.removed_from_fav')], 200);
    }
}
