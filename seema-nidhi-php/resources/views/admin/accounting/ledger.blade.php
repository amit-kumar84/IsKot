@extends('layouts.admin')
@section('page_title','General Ledger')

@section('content')
<div class="card p-0 overflow-hidden">
    <h2 class="font-display text-lg font-bold p-5 pb-3">Ledger Summary</h2>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
            <tr><th class="p-3 text-left">Account Head</th><th class="p-3 text-right">Debit</th><th class="p-3 text-right">Credit</th><th class="p-3 text-right">Balance</th></tr>
        </thead>
        <tbody>
        @forelse ($heads as $h)
            <tr class="border-t border-slate-100 dark:border-slate-800">
                <td class="p-3 font-semibold">{{ $h->account_head }}</td>
                <td class="p-3 text-right">₹ {{ number_format($h->debit_total, 2) }}</td>
                <td class="p-3 text-right">₹ {{ number_format($h->credit_total, 2) }}</td>
                <td class="p-3 text-right font-bold">₹ {{ number_format($h->credit_total - $h->debit_total, 2) }}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="p-12 text-center text-slate-500">No ledger data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
