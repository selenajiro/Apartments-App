<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;

class OTPController extends Controller
{
    private function sendWhatsAppMessage($to, $message) {
        $params = [
            'token' => env('ULTRAMSG_TOKEN'),
            'to' => $to,
            'body' => $message,
        ];
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => env('ULTRAMSG_API_URL')."/messages/chat",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => http_build_query($params),
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_HTTPHEADER => ["content-type: application/x-www-form-urlencoded"],
        ]);
        curl_exec($curl);
        curl_close($curl);
    }

    // 1. إرسال الكود عند نسيان كلمة المرور
    public function sendResetOtp(Request $request) {
        $request->validate(['mobile_number' => 'required']);

        // التأكد أولاً أن الرقم مسجل في التطبيق
        $userExists = User::where('mobile_number', $request->mobile_number)->exists();
        if (!$userExists) {
            return response()->json(['message' => 'هذا الرقم غير مسجل لدينا'], 404);
        }

        $code = rand(1000, 9999);
        Otp::updateOrCreate(
            ['mobile_number' => $request->mobile_number],
            ['code' => $code, 'expires_at' => Carbon::now()->addMinutes(15)]
        );

        $this->sendWhatsAppMessage($request->mobile_number, "كود إعادة تعيين كلمة المرور هو: $code");

        return response()->json(['success' => true, 'message' => 'تم إرسال الكود لواتساب']);
    }

    // 2. التحقق من الكود
    public function verifyResetOtp(Request $request) {
        $request->validate(['mobile_number' => 'required', 'code' => 'required']);

        $otp = Otp::where('mobile_number', $request->mobile_number)
                  ->where('code', $request->code)
                  ->where('expires_at', '>', Carbon::now())
                  ->first();

        if ($otp) {
            return response()->json(['success' => true, 'message' => 'الكود صحيح، يمكنك التغيير']);
        }
        return response()->json(['success' => false, 'message' => 'الكود خطأ أو منتهي'], 400);
    }
}