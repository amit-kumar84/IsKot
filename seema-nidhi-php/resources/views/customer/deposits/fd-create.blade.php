@extends('layouts.customer')
@section('title','Open Fixed Deposit')

@section('content')
<div class="max-w-2xl mx-auto card">
    <h1 class="font-display text-2xl font-bold mb-2">Open a Fixed Deposit</h1>
    <p class="text-sm text-slate-500 mb-6">Earn up to <strong>8.5% p.a.</strong> with flexible tenures.</p>

    <form method="POST" action="{{ route('customer.fd.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="label">Deposit Amount (₹)</label>
            <input type="number" name="deposit_amount" min="1000" max="5000000" step="500" required class="input" placeholder="e.g. 50000">
        </div>
        <div>
            <label class="label">Tenure (months)</label>
            <select name="tenure_months" required class="input">
                <option value="6">6 months @ 6.5%</option>
                <option value="12">12 months @ 7.0%</option>
                <option value="24" selected>24 months @ 7.5%</option>
                <option value="36">36 months @ 8.0%</option>
                <option value="60">60 months @ 8.5%</option>
            </select>
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label class="label">Nominee Name (optional)</label><input name="nominee_name" class="input"></div>
            <div><label class="label">Relationship</label><input name="nominee_relation" class="input" placeholder="e.g. Spouse"></div>
        </div>
        <button class="btn-primary w-full">Open Fixed Deposit →</button>
    </form>
</div>
@endsection
