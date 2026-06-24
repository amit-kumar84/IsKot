@extends('layouts.base')
@section('title','MPIN Login')

@section('body')
<div class="min-h-screen hero-gradient flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8 animate-fade-in">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-500 text-white shadow-glow mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>
            </div>
            <h1 class="font-display text-3xl font-bold">Login with MPIN</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Quick & secure access</p>
        </div>
        <div class="card animate-slide-up">
            <form method="POST" action="{{ route('auth.verify-mpin') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="label">Mobile Number</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-500 text-sm font-semibold">+91</span>
                        <input name="mobile_number" type="tel" maxlength="10" pattern="[6-9][0-9]{9}" required class="input pl-12 text-lg" placeholder="9876543210" />
                    </div>
                </div>
                <div>
                    <label class="label">MPIN</label>
                    <input name="mpin" type="password" maxlength="4" pattern="\d{4}" required class="input text-center text-2xl tracking-[1em] font-bold" placeholder="••••" />
                </div>
                @error('mpin') <p class="text-xs text-red-500">{{ $message }}</p>@enderror

                <button class="btn-primary w-full text-base">Login →</button>
                <div class="text-center text-sm">
                    <a href="{{ route('login') }}" class="text-brand-500">Use OTP instead</a>
                    <span class="mx-2 text-slate-300">·</span>
                    <a href="{{ route('auth.forgot-mpin') }}" class="text-slate-500">Forgot MPIN?</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
