<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MpinController extends Controller
{
    public function showCreate()
    {
        if (! Auth::check()) return redirect()->route('login');
        return view('auth.create-mpin');
    }

    public function storeMpin(Request $request)
    {
        $data = $request->validate([
            'mpin'         => ['required','digits:4'],
            'mpin_confirm' => ['required','same:mpin'],
        ]);

        $user = Auth::user();
        $user->update([
            'mpin_hash' => Hash::make($data['mpin']),
            'status'    => 'active',
        ]);
        return redirect()->route('customer.dashboard')->with('success', 'MPIN created. Welcome to Seema Nidhi!');
    }

    public function showLogin()
    {
        return view('auth.mpin');
    }

    public function verifyMpin(Request $request)
    {
        $data = $request->validate([
            'mobile_number' => ['required','regex:/^[6-9]\d{9}$/'],
            'mpin'          => ['required','digits:4'],
        ]);

        $user = User::where('mobile_number', $data['mobile_number'])
                    ->where('role', 'customer')
                    ->first();

        if (! $user || ! $user->mpin_hash || ! Hash::check($data['mpin'], $user->mpin_hash)) {
            $user?->increment('failed_login_attempts');
            return back()->withErrors(['mpin' => 'Invalid mobile or MPIN.']);
        }

        if ($user->status === 'blocked') {
            return back()->withErrors(['mpin' => 'Account is blocked. Contact support.']);
        }

        Auth::login($user, remember: true);
        $user->update(['last_login_at' => now(), 'failed_login_attempts' => 0]);

        return redirect()->route('customer.dashboard');
    }

    public function showForgot()
    {
        return view('auth.forgot-mpin');
    }
}
