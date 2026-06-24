@extends('layouts.admin')
@section('page_title',$user->customer_id)

@section('content')
<div class="space-y-6">

    <div class="card flex justify-between">
        <div>
            <div class="text-xs text-slate-500">Customer ID</div>
            <div class="font-display text-2xl font-bold">{{ $user->customer_id }}</div>
            <div class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ $user->profile?->fullName() ?: $user->name }} · +91 {{ $user->mobile_number }}</div>
        </div>
        <form method="POST" action="{{ route('admin.customers.block', $user) }}">@csrf
            <button class="{{ $user->status === 'blocked' ? 'btn-success' : 'btn-danger' }}">{{ $user->status === 'blocked' ? 'Unblock' : 'Block' }}</button>
        </form>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="card">
            <h2 class="font-display font-bold text-lg mb-3">Profile</h2>
            <dl class="grid grid-cols-2 gap-2 text-sm">
                <div><dt class="text-xs text-slate-500">DOB</dt><dd>{{ $user->profile?->dob?->format('d M Y') ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500">Aadhaar</dt><dd class="font-mono">{{ $user->profile?->aadhaar_number ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500">PAN</dt><dd class="font-mono">{{ $user->profile?->pan_number ?? '—' }}</dd></div>
                <div><dt class="text-xs text-slate-500">Income</dt><dd>₹ {{ number_format($user->profile?->monthly_income ?? 0) }}</dd></div>
                <div class="col-span-2"><dt class="text-xs text-slate-500">Address</dt><dd>{{ $user->profile?->address }}, {{ $user->profile?->city }} - {{ $user->profile?->pincode }}</dd></div>
            </dl>
        </div>
        <div class="card">
            <h2 class="font-display font-bold text-lg mb-3">Portfolio</h2>
            <dl class="grid grid-cols-2 gap-3 text-sm">
                <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-xl"><dt class="text-xs text-slate-500">FD Total</dt><dd class="font-bold">₹ {{ number_format($user->fds->sum('deposit_amount')) }}</dd></div>
                <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-xl"><dt class="text-xs text-slate-500">RD Total</dt><dd class="font-bold">₹ {{ number_format($user->rds->sum('monthly_installment')) }}/mo</dd></div>
                <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-xl"><dt class="text-xs text-slate-500">Loans</dt><dd class="font-bold">{{ $user->loans->count() }}</dd></div>
                <div class="p-3 bg-slate-50 dark:bg-slate-800 rounded-xl"><dt class="text-xs text-slate-500">Score</dt><dd class="font-bold">{{ $user->credit_score }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="card">
        <h2 class="font-display font-bold text-lg mb-3">Loan History</h2>
        <table class="w-full text-sm">
            <thead class="text-xs uppercase text-slate-500"><tr><th class="p-2 text-left">App No</th><th class="p-2">Type</th><th class="p-2 text-right">Amount</th><th class="p-2 text-center">Status</th></tr></thead>
            <tbody>
            @foreach ($user->loans as $l)
                <tr class="border-t border-slate-100 dark:border-slate-800"><td class="p-2 font-mono text-xs">{{ $l->application_no }}</td><td class="p-2 capitalize">{{ $l->loan_type }}</td><td class="p-2 text-right">₹ {{ number_format($l->requested_amount) }}</td><td class="p-2 text-center"><span class="{{ $l->statusBadgeClass() }}">{{ $l->statusLabel() }}</span></td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
