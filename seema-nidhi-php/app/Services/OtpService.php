<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\Otp;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class OtpService
{
    public function send(string $mobile, string $purpose = 'login', ?string $ip = null): array
    {
        $key = "otp:$mobile";
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return ['ok' => false, 'message' => 'Too many OTP requests. Please wait a few minutes.'];
        }
        RateLimiter::hit($key, 300);

        $code = config('app.env') === 'production'
            ? str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT)
            : config('services.otp.dev_code', '123456');

        $otp = Otp::create([
            'mobile_number' => $mobile,
            'otp_code'      => $code,
            'purpose'       => $purpose,
            'expires_at'    => now()->addMinutes((int) env('OTP_EXPIRY_MINUTES', 5)),
            'ip_address'    => $ip,
        ]);

        $this->dispatch($mobile, $code);

        return [
            'ok'       => true,
            'otp_id'   => $otp->id,
            'message'  => 'OTP sent successfully',
            'dev_code' => env('OTP_DEV_SHOW') ? $code : null,
        ];
    }

    public function verify(string $mobile, string $code, string $purpose = 'login'): bool
    {
        $otp = Otp::where('mobile_number', $mobile)
            ->where('purpose', $purpose)
            ->where('verified', false)
            ->latest()
            ->first();

        if (! $otp || $otp->isExpired()) return false;

        $otp->increment('attempts');
        if ($otp->attempts > 5) return false;

        if (hash_equals($otp->otp_code, $code)) {
            $otp->update(['verified' => true]);
            return true;
        }
        return false;
    }

    protected function dispatch(string $mobile, string $code): void
    {
        $provider = env('SMS_PROVIDER', 'log');
        $msg = "Seema Nidhi Limited: Your OTP is $code. Valid for 5 minutes. Do NOT share with anyone.";

        if ($provider === 'log') {
            Log::info("[SMS-MOCK] To $mobile: $msg");
            return;
        }

        if ($provider === 'twilio' && env('TWILIO_SID')) {
            // Placeholder – wire up Twilio SDK
            Log::info("[SMS-Twilio] To $mobile: $msg");
        }
    }
}
