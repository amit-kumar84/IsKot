@extends('layouts.admin')
@section('page_title','Loan Applications')

@section('content')
<div class="space-y-6">
    <form method="GET" class="flex flex-wrap gap-3 card">
        <input name="search" value="{{ request('search') }}" placeholder="Search application no, mobile, name..." class="input flex-1 min-w-[200px]">
        <select name="status" class="input w-44">
            <option value="">All Status</option>
            @foreach (['submitted','kyc_verification','credit_verification','field_verification','video_kyc','approved','offer_generated','offer_accepted','agreement_signed','disbursed','active','closed','rejected'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ', $s)) }}</option>
            @endforeach
        </select>
        <select name="loan_type" class="input w-44">
            <option value="">All Types</option>
            @foreach (['personal','gold','property','business','emergency'] as $t)
                <option value="{{ $t }}" {{ request('loan_type') === $t ? 'selected' : '' }}>{{ ucfirst($t) }}</option>
            @endforeach
        </select>
        <button class="btn-primary">Filter</button>
    </form>

    <div class="card overflow-hidden p-0">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
                <tr><th class="p-3 text-left">Application</th><th class="p-3 text-left">Customer</th><th class="p-3 text-left">Type</th><th class="p-3 text-right">Amount</th><th class="p-3 text-right">Tenure</th><th class="p-3 text-center">Risk</th><th class="p-3 text-center">Status</th><th class="p-3"></th></tr>
            </thead>
            <tbody>
            @forelse ($loans as $l)
                <tr class="border-t border-slate-100 dark:border-slate-800">
                    <td class="p-3 font-mono text-xs">{{ $l->application_no }}</td>
                    <td class="p-3">
                        <div class="font-semibold">{{ $l->user->name ?? '—' }}</div>
                        <div class="text-xs text-slate-500">+91 {{ $l->user->mobile_number }}</div>
                    </td>
                    <td class="p-3 capitalize">{{ $l->loan_type }}</td>
                    <td class="p-3 text-right font-bold">₹ {{ number_format($l->requested_amount) }}</td>
                    <td class="p-3 text-right">{{ $l->tenure_months }}m</td>
                    <td class="p-3 text-center"><span class="badge-info">{{ $l->risk_score ?? '—' }}</span></td>
                    <td class="p-3 text-center"><span class="{{ $l->statusBadgeClass() }}">{{ $l->statusLabel() }}</span></td>
                    <td class="p-3 text-right"><a href="{{ route('admin.loans.show',$l) }}" class="text-brand-500 font-semibold">Review →</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="p-12 text-center text-slate-500">No applications found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $loans->links() }}
</div>
@endsection
