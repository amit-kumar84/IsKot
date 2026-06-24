@extends('layouts.base')

@section('title','Login · Seema Nidhi')

@section('body')
<div class="min-h-screen hero-gradient flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8 animate-fade-in">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-500 text-white font-display text-2xl font-bold shadow-glow mb-4">S</div>
            <h1 class="font-display text-3xl font-bold">Welcome to Seema Nidhi</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Login securely with your mobile</p>
        </div>

        <div class="card animate-slide-up">
            <form method="POST" action="{{ route('auth.send-otp') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="label" for="mobile_number">Mobile Number</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm font-semibold">+91</span>
                        <input id="mobile_number" name="mobile_number" type="tel" maxlength="10" pattern="[6-9][0-9]{9}" required
                               value="{{ old('mobile_number') }}" class="input pl-12 text-lg tracking-wide" placeholder="9876543210" />
                    </div>
                    @error('mobile_number') <p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>
                <button class="btn-primary w-full text-base">Send OTP →</button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('auth.mpin') }}" class="text-sm text-brand-500 hover:underline">Have MPIN? Login here</a>
            </div>
        </div>

        <p class="text-center text-xs text-slate-500 mt-6">
            By continuing, you agree to Seema Nidhi's Terms & Privacy Policy.
        </p>

        <div class="text-center mt-4 text-xs text-slate-400">
            <span class="badge-info">Demo Mode</span>
            Mobile: <strong>9999999999</strong> · OTP: <strong>123456</strong> · MPIN: <strong>1234</strong>
        </div>
    </div>
</div>
@endsection
