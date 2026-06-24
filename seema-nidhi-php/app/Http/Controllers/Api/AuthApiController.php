<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthApiController extends Controller
{
    public function sendOtp(Request $r, OtpService $svc)
    {
        $r->validate(['mobile_number' => ['required','regex:/^[6-9]\d{9}$/']]);
        return response()->json($svc->send($r->mobile_number, 'login', $r->ip()));
    }

    public function verifyOtp(Request $r, OtpService $svc)
    {
        $r->validate([
            'mobile_number' => ['required','regex:/^[6-9]\d{9}$/'],
            'otp'           => ['required','digits:6'],
        ]);

        if (! $svc->verify($r->mobile_number, $r->otp)) {
            return response()->json(['ok' => false, 'message' => 'Invalid or expired OTP'], 422);
        }

        $user = User::firstOrCreate(
            ['mobile_number' => $r->mobile_number],
            ['role' => 'customer', 'status' => 'pending']
        );

        $token = $user->createToken('mobile-app')->plainTextToken;
        return response()->json(['ok' => true, 'user' => $user, 'token' => $token, 'needs_mpin' => ! $user->mpin_hash]);
    }

    public function setMpin(Request $r)
    {
        $r->validate(['mpin' => ['required','digits:4']]);
        $r->user()->update(['mpin_hash' => Hash::make($r->mpin), 'status' => 'active']);
        return response()->json(['ok' => true]);
    }

    public function loginMpin(Request $r)
    {
        $r->validate([
            'mobile_number' => ['required','regex:/^[6-9]\d{9}$/'],
            'mpin'          => ['required','digits:4'],
        ]);
        $user = User::where('mobile_number', $r->mobile_number)->where('role','customer')->first();
        if (! $user || ! Hash::check($r->mpin, $user->mpin_hash ?? '')) {
            return response()->json(['ok' => false, 'message' => 'Invalid credentials'], 401);
        }
        $token = $user->createToken('mobile-app')->plainTextToken;
        $user->update(['last_login_at' => now()]);
        return response()->json(['ok' => true, 'user' => $user, 'token' => $token]);
    }

    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()?->delete();
        return response()->json(['ok' => true]);
    }

    public function me(Request $r)
    {
        return response()->json(['ok' => true, 'user' => $r->user()->load('profile')]);
    }
}
