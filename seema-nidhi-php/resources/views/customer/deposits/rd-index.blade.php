@extends('layouts.customer')
@section('title','Recurring Deposits')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between">
        <h1 class="font-display text-2xl font-bold">My Recurring Deposits</h1>
        <a href="{{ route('customer.rd.create') }}" class="btn-primary">+ Open RD</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($rds as $rd)
            <div class="card">
                <div class="text-xs text-slate-500 font-mono">{{ $rd->rd_no }}</div>
                <div class="font-display text-2xl font-bold mt-2">₹ {{ number_format($rd->monthly_installment) }}/mo</div>
                <div class="text-xs text-slate-500 mt-1">@ {{ $rd->interest_rate }}% · {{ $rd->tenure_months }} months</div>
                <hr class="my-4 border-slate-200 dark:border-slate-700">
                <div class="text-xs text-slate-500">Maturity Amount</div>
                <div class="text-lg font-bold text-emerald-600">₹ {{ number_format($rd->maturity_amount,0) }}</div>
                <div class="text-xs text-slate-500">on {{ $rd->maturity_date->format('d M Y') }}</div>
            </div>
        @empty
            <div class="card sm:col-span-2 lg:col-span-3 text-center py-12">
                <p class="text-slate-500">No RDs yet. <a href="{{ route('customer.rd.create') }}" class="text-brand-500 font-semibold">Open your first RD →</a></p>
            </div>
        @endforelse
    </div>
    {{ $rds->links() }}
</div>
@endsection
