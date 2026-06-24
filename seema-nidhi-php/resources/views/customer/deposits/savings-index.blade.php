@extends('layouts.customer')
@section('title','Savings Account')

@section('content')
<div class="space-y-6">
    <h1 class="font-display text-2xl font-bold">My Savings Account</h1>

    @forelse ($accounts as $sa)
        <div class="card bg-gradient-to-br from-purple-500 via-brand-500 to-emerald-500 text-white border-0">
            <div class="flex justify-between">
                <div>
                    <div class="text-xs uppercase tracking-wider opacity-70">Account Number</div>
                    <div class="font-mono text-lg">{{ $sa->account_no }}</div>
                </div>
                <span class="badge bg-white/20 text-white">{{ ucfirst($sa->status) }}</span>
            </div>
            <div class="mt-6">
                <div class="text-xs opacity-70">Available Balance</div>
                <div class="font-display text-4xl font-extrabold">₹ {{ number_format($sa->balance, 2) }}</div>
            </div>
            <div class="text-xs opacity-70 mt-2">Earning {{ $sa->interest_rate }}% p.a.</div>
        </div>
    @empty
        <div class="card text-center py-12">
            <p class="text-slate-500 mb-4">No savings account yet.</p>
            <form method="POST" action="{{ route('customer.savings.open') }}">
                @csrf
                <button class="btn-primary">Open Savings Account →</button>
            </form>
        </div>
    @endforelse
</div>
@endsection
