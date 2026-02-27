<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Http\Resources\UserProfileResource;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'mobile_number' => 'required|unique:users|digits:12',
            'password' => 'required|string|min:8|confirmed',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'personal_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'id_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $personalPhotoPath = null;
        $idPhotoPath = null;

        try {
            $personalPhotoPath = $request->file('personal_photo')->store('profile_photos', 'public');
            $idPhotoPath = $request->file('id_photo')->store('id_photos', 'public');

            $user = User::create([
                'mobile_number' => $request->mobile_number,
                'password' => Hash::make($request->password),
                'status' => 'pending',
                'is_admin' => false,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'birth_date' => $request->birth_date,
                'personal_photo' => $personalPhotoPath,
                'id_photo' => $idPhotoPath,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => __('messages.register_success'),
                'user_status' => $user->status,
            ], 201);

        } catch (\Throwable $e) {
            // حذف الصور في حال فشل إنشاء المستخدم
            if ($personalPhotoPath) Storage::disk('public')->delete($personalPhotoPath);
            if ($idPhotoPath) Storage::disk('public')->delete($idPhotoPath);
            
            return response()->json([
                'status' => 'error', 
                'message' => __('messages.register_failed')
            ], 500);
        }
    }

    public function login(Request $request)
    {
        $request->validate([
            'mobile_number' => 'required|digits:12',
            'password' => 'required',
        ]);

        $user = User::where('mobile_number', $request->mobile_number)->first();
        
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => __('messages.invalid_credentials')], 401);
        }

        if ($user->status !== 'approved') {
            return response()->json([
                'message' => __('messages.account_not_ready') . $user->status
            ], 403);
        }

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status' => 'success',
            'token' => $token,
            'user' => new UserProfileResource($user),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => __('messages.logout_success')]);
    }

    public function profile(Request $request)
    {
        return new UserProfileResource($request->user());
    }

public function resetPassword(Request $request) {
    $request->validate([
        'mobile_number' => 'required',
        'password' => 'required|min:8|confirmed'
    ]);

    $user = User::where('mobile_number', $request->mobile_number)->first();
    $user->password = Hash::make($request->password);
    $user->save();

    return response()->json(['message' => 'تم تحديث كلمة المرور بنجاح']);
}

}
