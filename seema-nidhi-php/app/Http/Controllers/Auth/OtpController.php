<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginHistory;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OtpController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function sendOtp(Request $request, OtpService $otp)
    {
        $data = $request->validate([
            'mobile_number' => ['required','regex:/^[6-9]\d{9}$/'],
        ]);

        $res = $otp->send($data['mobile_number'], 'login', $request->ip());

        if (! $res['ok']) {
            return back()->withErrors(['mobile_number' => $res['message']]);
        }

        session(['otp_mobile' => $data['mobile_number']]);

        return redirect()->route('auth.verify-form')->with([
            'flash_otp' => $res['dev_code'] ?? null,
        ]);
    }

    public function showVerify()
    {
        if (! session('otp_mobile')) return redirect()->route('login');
        return view('auth.verify-otp', ['mobile' => session('otp_mobile')]);
    }

    public function verifyOtp(Request $request, OtpService $otp)
    {
        $data = $request->validate([
            'mobile_number' => ['required','regex:/^[6-9]\d{9}$/'],
            'otp'           => ['required','digits:6'],
        ]);

        if (! $otp->verify($data['mobile_number'], $data['otp'])) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $user = User::firstOrCreate(
            ['mobile_number' => $data['mobile_number']],
            [
                'role'        => 'customer',
                'status'      => 'pending',
                'customer_id' => 'SNL-'.now()->format('Y').'-'.str_pad((string) (User::max('id') + 1), 6, '0', STR_PAD_LEFT),
            ]
        );

        Auth::login($user, remember: true);

        LoginHistory::create([
            'user_id'      => $user->id,
            'ip_address'   => $request->ip(),
            'user_agent'   => $request->userAgent(),
            'result'       => 'success',
            'logged_in_at' => now(),
        ]);

        $user->update(['last_login_at' => now()]);

        return $user->mpin_hash
            ? redirect()->route('customer.dashboard')
            : redirect()->route('auth.create-mpin');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
