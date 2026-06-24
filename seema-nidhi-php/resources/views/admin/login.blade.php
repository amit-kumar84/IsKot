@extends('layouts.base')
@section('title','Admin Login')

@section('body')
<div class="min-h-screen bg-slate-900 flex items-center justify-center px-4 text-white">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-gradient-to-br from-brand-500 to-emerald-500 text-white font-display text-2xl font-bold shadow-glow mb-4">S</div>
            <h1 class="font-display text-3xl font-bold">Admin Console</h1>
            <p class="text-sm text-slate-400 mt-1">Authorised personnel only</p>
        </div>
        <div class="bg-slate-800 rounded-2xl p-6 shadow-xl">
            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="text-sm font-semibold mb-1.5 block">Email</label>
                    <input type="email" name="email" required value="{{ old('email','admin@seemanidhi.com') }}" class="w-full rounded-xl bg-slate-900 border-slate-700 text-white">
                </div>
                <div>
                    <label class="text-sm font-semibold mb-1.5 block">Password</label>
                    <input type="password" name="password" required class="w-full rounded-xl bg-slate-900 border-slate-700 text-white">
                </div>
                @error('email') <p class="text-xs text-red-400">{{ $message }}</p>@enderror
                <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="remember" class="rounded">Remember me</label>
                <button class="w-full bg-brand-500 hover:bg-brand-600 text-white py-3 rounded-xl font-semibold">Sign In →</button>
            </form>
        </div>
        <div class="text-center text-xs text-slate-500 mt-4">
            Demo: <code>admin@seemanidhi.com / Admin@123</code>
        </div>
    </div>
</div>
@endsection
