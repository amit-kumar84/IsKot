@extends('layouts.admin')
@section('page_title','Loan Report')

@section('content')
<form method="GET" class="card flex flex-wrap gap-3 mb-4">
    <select name="status" class="input w-44">
        <option value="">All</option>
        @foreach (['submitted','approved','disbursed','active','closed','rejected'] as $s)
            <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button class="btn-primary">Filter</button>
</form>

<div class="card overflow-hidden p-0">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
            <tr><th class="p-3 text-left">App No</th><th class="p-3 text-left">Customer</th><th class="p-3 text-left">Type</th><th class="p-3 text-right">Amount</th><th class="p-3 text-center">Status</th></tr>
        </thead>
        <tbody>
        @foreach ($rows as $r)
            <tr class="border-t border-slate-100 dark:border-slate-800">
                <td class="p-3 font-mono text-xs">{{ $r->application_no }}</td>
                <td class="p-3">{{ $r->user->name ?? $r->user->mobile_number }}</td>
                <td class="p-3 capitalize">{{ $r->loan_type }}</td>
                <td class="p-3 text-right font-bold">₹ {{ number_format($r->requested_amount) }}</td>
                <td class="p-3 text-center"><span class="{{ $r->statusBadgeClass() }}">{{ $r->statusLabel() }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $rows->links() }}
@endsection
