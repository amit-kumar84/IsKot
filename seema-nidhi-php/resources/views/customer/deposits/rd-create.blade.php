@extends('layouts.customer')
@section('title','Open Recurring Deposit')

@section('content')
<div class="max-w-2xl mx-auto card">
    <h1 class="font-display text-2xl font-bold mb-6">Open a Recurring Deposit</h1>
    <form method="POST" action="{{ route('customer.rd.store') }}" class="space-y-5">
        @csrf
        <div><label class="label">Monthly Installment (₹)</label><input type="number" name="monthly_installment" min="500" required class="input"></div>
        <div>
            <label class="label">Tenure (months)</label>
            <select name="tenure_months" required class="input">
                <option value="12">12 months</option>
                <option value="24" selected>24 months</option>
                <option value="36">36 months</option>
                <option value="60">60 months</option>
            </select>
        </div>
        <button class="btn-primary w-full">Open RD →</button>
    </form>
</div>
@endsection
