@extends('layouts.admin')
@section('page_title','Profit & Loss')

@section('content')
<div class="max-w-2xl mx-auto card">
    <h1 class="font-display text-2xl font-bold mb-6">Profit & Loss Statement</h1>
    <div class="space-y-3 text-sm">
        <div class="flex justify-between py-3 border-b border-slate-200 dark:border-slate-700">
            <span>Total Income (Interest + Fees)</span><span class="font-bold text-emerald-500">₹ {{ number_format($income, 2) }}</span>
        </div>
        <div class="flex justify-between py-3 border-b border-slate-200 dark:border-slate-700">
            <span>Total Expense (Disbursement)</span><span class="font-bold text-red-500">₹ {{ number_format($expense, 2) }}</span>
        </div>
        <div class="flex justify-between py-3 text-lg font-display font-bold">
            <span>Net Profit</span>
            <span class="{{ $profit >= 0 ? 'text-emerald-500' : 'text-red-500' }}">₹ {{ number_format($profit, 2) }}</span>
        </div>
    </div>
</div>
@endsection
