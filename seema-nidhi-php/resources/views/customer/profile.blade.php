@extends('layouts.customer')
@section('title','My Profile')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <h1 class="font-display text-2xl font-bold">My Profile</h1>

    <div class="card">
        <form method="POST" action="{{ route('customer.profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="label">Full Name</label><input name="name" value="{{ $user->name }}" class="input"></div>
                <div><label class="label">Email</label><input type="email" name="email" value="{{ $user->email }}" class="input"></div>
                <div><label class="label">First Name</label><input name="first_name" value="{{ $user->profile?->first_name }}" class="input"></div>
                <div><label class="label">Last Name</label><input name="last_name" value="{{ $user->profile?->last_name }}" class="input"></div>
                <div><label class="label">Date of Birth</label><input type="date" name="dob" value="{{ $user->profile?->dob?->toDateString() }}" class="input"></div>
                <div><label class="label">Monthly Income</label><input type="number" name="monthly_income" value="{{ $user->profile?->monthly_income }}" class="input"></div>
                <div class="sm:col-span-2"><label class="label">Address</label><textarea name="address" class="input">{{ $user->profile?->address }}</textarea></div>
            </div>
            <button class="btn-primary">Save Profile</button>
        </form>
    </div>

    <div class="card">
        <h2 class="font-display font-bold text-lg mb-4">Account Info</h2>
        <dl class="grid sm:grid-cols-2 gap-3 text-sm">
            <div><dt class="text-slate-500">Customer ID</dt><dd class="font-mono font-semibold">{{ $user->customer_id }}</dd></div>
            <div><dt class="text-slate-500">Mobile</dt><dd class="font-semibold">+91 {{ $user->mobile_number }}</dd></div>
            <div><dt class="text-slate-500">Status</dt><dd><span class="badge-success">{{ ucfirst($user->status) }}</span></dd></div>
            <div><dt class="text-slate-500">Member Since</dt><dd>{{ $user->created_at->format('M Y') }}</dd></div>
        </dl>
    </div>
</div>
@endsection
