@extends('layouts.base')
@section('title','Verify OTP')

@section('body')
<div class="min-h-screen hero-gradient flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8 animate-fade-in">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-500 text-white shadow-glow mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            <h1 class="font-display text-3xl font-bold">Enter OTP</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">We sent a code to <strong>+91 {{ $mobile }}</strong></p>
            @if (session('flash_otp'))
                <p class="text-xs text-emerald-600 dark:text-emerald-400 mt-2">
                    <span class="badge-success">Dev OTP: {{ session('flash_otp') }}</span>
                </p>
            @endif
        </div>

        <div class="card animate-slide-up">
            <form method="POST" action="{{ route('auth.verify-otp') }}" class="space-y-5">
                @csrf
                <input type="hidden" name="mobile_number" value="{{ $mobile }}">

                <div x-data="{ digits: ['','','','','',''] }">
                    <label class="label text-center block">6-Digit OTP</label>
                    <div class="flex gap-2 justify-center">
                        @for ($i = 0; $i < 6; $i++)
                            <input type="text" maxlength="1" inputmode="numeric" pattern="\d"
                                   x-model="digits[{{ $i }}]"
                                   @input="if($event.target.value) $event.target.nextElementSibling?.focus()"
                                   @keydown.backspace="if(!$event.target.value) $event.target.previousElementSibling?.focus()"
                                   class="input w-12 h-14 text-center text-2xl font-bold" />
                        @endfor
                    </div>
                    <input type="hidden" name="otp" :value="digits.join('')">
                </div>

                @error('otp') <p class="text-xs text-red-500 text-center">{{ $message }}</p>@enderror

                <button class="btn-primary w-full text-base">Verify & Continue →</button>
            </form>

            <div class="mt-5 text-center text-sm text-slate-500">
                Didn't receive? <a href="{{ route('login') }}" class="text-brand-500 font-semibold">Resend</a>
            </div>
        </div>
    </div>
</div>
@endsection
