@extends('layouts.admin')
@section('page_title','Recurring Deposits')

@section('content')
<div class="card p-0 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
            <tr><th class="p-3 text-left">RD No</th><th class="p-3 text-left">Customer</th><th class="p-3 text-right">Monthly</th><th class="p-3 text-right">Tenure</th><th class="p-3 text-right">Maturity</th></tr>
        </thead>
        <tbody>
        @foreach ($items as $rd)
            <tr class="border-t border-slate-100 dark:border-slate-800">
                <td class="p-3 font-mono text-xs">{{ $rd->rd_no }}</td>
                <td class="p-3">{{ $rd->user->name ?? $rd->user->mobile_number }}</td>
                <td class="p-3 text-right">₹ {{ number_format($rd->monthly_installment) }}</td>
                <td class="p-3 text-right">{{ $rd->tenure_months }}m</td>
                <td class="p-3 text-right">₹ {{ number_format($rd->maturity_amount) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $items->links() }}
@endsection
