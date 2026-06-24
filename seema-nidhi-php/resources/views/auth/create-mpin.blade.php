@extends('layouts.base')
@section('title','Create MPIN')

@section('body')
<div class="min-h-screen hero-gradient flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <div class="text-center mb-8 animate-fade-in">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-500 text-white shadow-glow mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
            </div>
            <h1 class="font-display text-3xl font-bold">Create Your MPIN</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">A 4-digit MPIN for quick & secure login</p>
        </div>

        <div class="card animate-slide-up">
            <form method="POST" action="{{ route('auth.store-mpin') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="label" for="mpin">New 4-digit MPIN</label>
                    <input id="mpin" name="mpin" type="password" maxlength="4" pattern="\d{4}" required
                           class="input text-center text-2xl tracking-[1em] font-bold" placeholder="••••" />
                </div>
                <div>
                    <label class="label" for="mpin_confirm">Confirm MPIN</label>
                    <input id="mpin_confirm" name="mpin_confirm" type="password" maxlength="4" pattern="\d{4}" required
                           class="input text-center text-2xl tracking-[1em] font-bold" placeholder="••••" />
                </div>
                @error('mpin') <p class="text-xs text-red-500">{{ $message }}</p>@enderror

                <button class="btn-primary w-full text-base">Create MPIN →</button>
            </form>
        </div>
    </div>
</div>
@endsection
