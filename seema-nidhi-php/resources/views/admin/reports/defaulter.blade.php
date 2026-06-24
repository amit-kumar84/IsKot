@extends('layouts.admin')
@section('page_title','Defaulter Report')

@section('content')
<div class="card overflow-hidden p-0">
    <h2 class="font-display text-lg font-bold p-5 pb-3">Defaulter / Overdue EMIs</h2>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
            <tr><th class="p-3 text-left">Loan</th><th class="p-3 text-left">Customer</th><th class="p-3 text-left">EMI #</th><th class="p-3">Due</th><th class="p-3 text-right">Amount</th><th class="p-3 text-center">Status</th></tr>
        </thead>
        <tbody>
        @foreach ($rows as $r)
            <tr class="border-t border-slate-100 dark:border-slate-800">
                <td class="p-3 font-mono text-xs">{{ $r->application->application_no }}</td>
                <td class="p-3">{{ $r->application->user->name ?? $r->application->user->mobile_number }}</td>
                <td class="p-3">{{ $r->installment_no }}</td>
                <td class="p-3">{{ $r->due_date->format('d M Y') }}</td>
                <td class="p-3 text-right font-bold">₹ {{ number_format($r->total_due, 2) }}</td>
                <td class="p-3 text-center"><span class="badge-danger">Overdue</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $rows->links() }}
@endsection
