@extends('layouts.base')
@section('title','Forgot MPIN')

@section('body')
<div class="min-h-screen hero-gradient flex items-center justify-center px-4 py-12">
    <div class="card max-w-md w-full">
        <h1 class="font-display text-2xl font-bold">Forgot MPIN?</h1>
        <p class="text-sm text-slate-600 dark:text-slate-300 mt-2">
            Please <a class="text-brand-500 font-semibold" href="{{ route('login') }}">login via OTP</a> and you'll be able to set a new MPIN.
        </p>
    </div>
</div>
@endsection
