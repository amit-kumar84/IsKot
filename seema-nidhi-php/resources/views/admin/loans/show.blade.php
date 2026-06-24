@extends('layouts.admin')
@section('page_title',$loan->application_no)

@section('content')
<div class="space-y-6">
    {{-- Header --}}
    <div class="card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs text-slate-500">Application</div>
            <div class="font-display text-2xl font-bold">{{ $loan->application_no }}</div>
            <div class="text-sm text-slate-600 dark:text-slate-300 mt-1">{{ $loan->user->name }} · +91 {{ $loan->user->mobile_number }}</div>
        </div>
        <span class="{{ $loan->statusBadgeClass() }} text-base">{{ $loan->statusLabel() }}</span>
    </div>

    {{-- KYC + Personal --}}
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="card lg:col-span-2">
            <h2 class="font-display text-lg font-bold mb-4">Applicant Details</h2>
            @php $p = $loan->applicant_snapshot ?? []; @endphp
            <dl class="grid sm:grid-cols-2 gap-3 text-sm">
                <div><dt class="text-slate-500 text-xs">Name</dt><dd class="font-semibold">{{ ($p['first_name'] ?? '').' '.($p['last_name'] ?? '') }}</dd></div>
                <div><dt class="text-slate-500 text-xs">DOB</dt><dd>{{ $p['dob'] ?? '—' }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Aadhaar</dt><dd class="font-mono">{{ $p['aadhaar_number'] ?? '—' }}</dd></div>
                <div><dt class="text-slate-500 text-xs">PAN</dt><dd class="font-mono">{{ $p['pan_number'] ?? '—' }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Address</dt><dd>{{ ($p['address'] ?? '').', '.($p['city'] ?? '').' - '.($p['pincode'] ?? '') }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Occupation</dt><dd>{{ ucfirst(str_replace('_',' ',$p['occupation_type'] ?? '—')) }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Employer</dt><dd>{{ $p['employer_name'] ?? '—' }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Monthly Income</dt><dd class="font-bold">₹ {{ number_format($p['monthly_income'] ?? 0) }}</dd></div>
                <div><dt class="text-slate-500 text-xs">Bank A/c</dt><dd class="font-mono">{{ $p['bank_account_number'] ?? '—' }} ({{ $p['bank_ifsc'] ?? '—' }})</dd></div>
            </dl>

            <h3 class="font-semibold mt-6 mb-3">References</h3>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach ($loan->references as $ref)
                    <div class="border border-slate-200 dark:border-slate-700 rounded-xl p-3 text-sm">
                        <div class="font-semibold">{{ $ref->name }}</div>
                        <div class="text-xs text-slate-500">{{ $ref->relationship }} · {{ $ref->mobile_number }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Workflow actions --}}
        <div class="card space-y-3">
            <h2 class="font-display text-lg font-bold">Workflow Actions</h2>
            <div class="text-xs text-slate-500">Risk Score: <strong class="text-brand-500">{{ $loan->risk_score ?? '—' }}</strong></div>

            @if (in_array($loan->status, ['submitted']))
                <form method="POST" action="{{ route('admin.loans.kyc',$loan) }}">@csrf <button class="btn-primary w-full">✓ Verify KYC</button></form>
            @endif
            @if ($loan->status === 'kyc_verification')
                <form method="POST" action="{{ route('admin.loans.credit',$loan) }}">@csrf <button class="btn-primary w-full">✓ Credit Check Done</button></form>
            @endif
            @if ($loan->status === 'credit_verification')
                <form method="POST" action="{{ route('admin.loans.field',$loan) }}" class="space-y-2">
                    @csrf
                    <input name="notes" placeholder="Field notes" class="input text-sm">
                    <button class="btn-primary w-full">✓ Field Verified</button>
                </form>
            @endif
            @if ($loan->status === 'video_kyc')
                <form method="POST" action="{{ route('admin.loans.video',$loan) }}">@csrf <button class="btn-primary w-full">✓ Approve Video KYC</button></form>
            @endif

            @if (in_array($loan->status,['approved','video_kyc']))
                <form method="POST" action="{{ route('admin.loans.offer',$loan) }}" class="space-y-2 mt-4 pt-4 border-t border-slate-200 dark:border-slate-700">
                    @csrf
                    <div class="text-sm font-semibold">Generate Offer</div>
                    <input type="number" name="approved_amount" placeholder="Approved Amount" value="{{ $loan->requested_amount }}" required class="input text-sm">
                    <input type="number" step="0.1" name="interest_rate" placeholder="Interest Rate %" value="14" required class="input text-sm">
                    <input type="number" name="tenure_months" placeholder="Tenure (months)" value="{{ $loan->tenure_months }}" required class="input text-sm">
                    <input type="number" name="processing_fee" placeholder="Processing fee" value="1000" class="input text-sm">
                    <button class="btn-success w-full">📤 Generate & Send Offer</button>
                </form>
            @endif

            @if ($loan->status === 'agreement_signed')
                <form method="POST" action="{{ route('admin.loans.disburse',$loan) }}">@csrf <button class="btn-success w-full">💰 Disburse Loan</button></form>
            @endif

            <form method="POST" action="{{ route('admin.loans.reject',$loan) }}" class="space-y-2 pt-4 border-t border-slate-200 dark:border-slate-700 mt-4">
                @csrf
                <input name="reason" placeholder="Rejection reason" class="input text-sm">
                <button class="btn-danger w-full">✗ Reject</button>
            </form>
        </div>
    </div>

    {{-- Offer summary --}}
    @if ($loan->offer)
        <div class="card">
            <h2 class="font-display text-lg font-bold mb-3">Offer Details</h2>
            <div class="grid sm:grid-cols-4 gap-3 text-sm">
                <div><dt class="text-xs text-slate-500">Approved</dt><dd class="font-bold">₹ {{ number_format($loan->offer->approved_amount) }}</dd></div>
                <div><dt class="text-xs text-slate-500">Rate</dt><dd class="font-bold">{{ $loan->offer->interest_rate }}%</dd></div>
                <div><dt class="text-xs text-slate-500">EMI</dt><dd class="font-bold">₹ {{ number_format($loan->offer->emi_amount, 2) }}</dd></div>
                <div><dt class="text-xs text-slate-500">Total Payable</dt><dd class="font-bold">₹ {{ number_format($loan->offer->total_payable) }}</dd></div>
            </div>
        </div>
    @endif

    {{-- Workflow history --}}
    @if ($loan->workflow_history)
        <div class="card">
            <h2 class="font-display text-lg font-bold mb-3">Audit Trail</h2>
            <div class="space-y-2">
                @foreach (array_reverse($loan->workflow_history) as $h)
                    <div class="flex gap-3 text-sm border-l-2 border-brand-500 pl-3">
                        <div class="text-xs text-slate-500 w-32 shrink-0">{{ \Carbon\Carbon::parse($h['at'])->format('d M, H:i') }}</div>
                        <div>
                            <strong>{{ ucwords(str_replace('_',' ',$h['from'] ?? '')) }} → {{ ucwords(str_replace('_',' ',$h['to'])) }}</strong>
                            @if (!empty($h['note']))<div class="text-xs text-slate-500">{{ $h['note'] }}</div>@endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
