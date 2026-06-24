@extends('layouts.customer')
@section('title', $loan->application_no)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header --}}
    <div class="card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs text-slate-500">Application No.</div>
            <div class="font-display text-2xl font-bold">{{ $loan->application_no }}</div>
            <div class="text-sm text-slate-600 dark:text-slate-300 mt-1 capitalize">{{ $loan->loan_type }} loan · ₹{{ number_format($loan->requested_amount) }} for {{ $loan->tenure_months }} months</div>
        </div>
        <span class="{{ $loan->statusBadgeClass() }} text-base">{{ $loan->statusLabel() }}</span>
    </div>

    {{-- Workflow timeline --}}
    <div class="card">
        <h2 class="font-display text-lg font-bold mb-4">Workflow Progress</h2>
        @php
            $stages = ['submitted','kyc_verification','credit_verification','field_verification','video_kyc','approved','offer_generated','offer_accepted','agreement_signed','disbursed','active','closed'];
            $currentIdx = array_search($loan->status, $stages);
            if ($currentIdx === false) $currentIdx = 0;
        @endphp
        <div class="grid grid-cols-3 sm:grid-cols-6 lg:grid-cols-12 gap-2">
            @foreach ($stages as $i => $s)
                <div class="text-center">
                    <div class="w-8 h-8 mx-auto rounded-full flex items-center justify-center text-xs font-bold
                        {{ $i < $currentIdx ? 'bg-emerald-500 text-white' : ($i === $currentIdx ? 'bg-brand-500 text-white shadow-glow animate-pulse-soft' : 'bg-slate-200 dark:bg-slate-700 text-slate-500') }}">
                        {{ $i + 1 }}
                    </div>
                    <div class="text-[10px] mt-1 text-slate-500">{{ ucwords(str_replace('_',' ',$s)) }}</div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Offer card (when generated) --}}
    @if ($loan->offer && in_array($loan->status, ['offer_generated','offer_accepted','agreement_signed','disbursed','active']))
        <div class="card bg-gradient-to-br from-brand-500 to-emerald-500 text-white border-0 shadow-glow">
            <div class="flex justify-between items-start">
                <div>
                    <div class="text-xs uppercase tracking-wider opacity-80">Approved Offer</div>
                    <div class="font-display text-4xl font-extrabold mt-1">₹ {{ number_format($loan->offer->approved_amount, 0) }}</div>
                    <div class="text-sm opacity-80 mt-1">@ {{ $loan->offer->interest_rate }}% p.a. · {{ $loan->offer->tenure_months }} months</div>
                </div>
                <span class="badge bg-white/20 text-white">{{ ucfirst($loan->offer->status) }}</span>
            </div>
            <div class="grid sm:grid-cols-4 gap-3 mt-6">
                <div class="bg-white/10 backdrop-blur rounded-xl p-3"><div class="text-[10px] opacity-70">EMI</div><div class="font-bold">₹ {{ number_format($loan->offer->emi_amount,2) }}</div></div>
                <div class="bg-white/10 backdrop-blur rounded-xl p-3"><div class="text-[10px] opacity-70">Processing Fee</div><div class="font-bold">₹ {{ number_format($loan->offer->processing_fee,0) }}</div></div>
                <div class="bg-white/10 backdrop-blur rounded-xl p-3"><div class="text-[10px] opacity-70">Disbursement</div><div class="font-bold">₹ {{ number_format($loan->offer->disbursement_amount,0) }}</div></div>
                <div class="bg-white/10 backdrop-blur rounded-xl p-3"><div class="text-[10px] opacity-70">Total Payable</div><div class="font-bold">₹ {{ number_format($loan->offer->total_payable,0) }}</div></div>
            </div>

            @if ($loan->offer->status === 'pending')
                <div class="mt-6 flex flex-wrap gap-2">
                    <form method="POST" action="{{ route('customer.loans.accept', $loan) }}">@csrf
                        <button class="bg-white text-emerald-700 px-5 py-2.5 rounded-xl font-bold hover:bg-emerald-50">Accept Offer ✓</button>
                    </form>
                    <form method="POST" action="{{ route('customer.loans.reject', $loan) }}">@csrf
                        <button class="bg-white/20 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-white/30">Reject</button>
                    </form>
                </div>
            @endif

            @if ($loan->status === 'offer_accepted')
                <div class="mt-6 p-4 bg-white/10 rounded-xl">
                    <div class="font-semibold mb-2">Next step: Digitally sign agreement</div>
                    <div class="flex gap-2">
                        <a href="{{ route('customer.loans.agreement', $loan) }}" target="_blank" class="bg-white text-emerald-700 px-4 py-2 rounded-xl font-semibold text-sm">Preview Agreement (PDF)</a>
                        <form method="POST" action="{{ route('customer.loans.sign', $loan) }}">@csrf
                            <button class="bg-white/20 text-white px-4 py-2 rounded-xl font-semibold text-sm">e-Sign Agreement</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    @endif

    {{-- Video KYC prompt --}}
    @if ($loan->status === 'field_verification' || $loan->status === 'video_kyc')
        <div class="card border-l-4 border-amber-500">
            <div class="font-bold">📹 Complete Video KYC</div>
            <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Upload a live selfie and a short video.</p>
            <a href="{{ route('customer.loans.video-kyc', $loan) }}" class="btn-primary mt-3">Start Video KYC →</a>
        </div>
    @endif

    {{-- EMI Schedule --}}
    @if ($loan->emiSchedule->isNotEmpty())
        <div class="card overflow-hidden p-0">
            <h2 class="font-display text-lg font-bold p-5 pb-3">EMI Schedule</h2>
            <table class="w-full text-sm">
                <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
                    <tr><th class="p-3 text-left">#</th><th class="p-3 text-left">Due Date</th><th class="p-3 text-right">Principal</th><th class="p-3 text-right">Interest</th><th class="p-3 text-right">Total</th><th class="p-3 text-center">Status</th></tr>
                </thead>
                <tbody>
                @foreach ($loan->emiSchedule as $emi)
                    <tr class="border-t border-slate-100 dark:border-slate-800">
                        <td class="p-3">{{ $emi->installment_no }}</td>
                        <td class="p-3">{{ $emi->due_date->format('d M Y') }}</td>
                        <td class="p-3 text-right">₹ {{ number_format($emi->principal_amount,2) }}</td>
                        <td class="p-3 text-right">₹ {{ number_format($emi->interest_amount,2) }}</td>
                        <td class="p-3 text-right font-bold">₹ {{ number_format($emi->total_due,2) }}</td>
                        <td class="p-3 text-center">
                            @if ($emi->status === 'paid') <span class="badge-success">Paid</span>
                            @elseif ($emi->isOverdue()) <span class="badge-danger">Overdue</span>
                            @else <span class="badge-warning">Pending</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
