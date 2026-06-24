@extends('layouts.admin')
@section('page_title','Cashbook')

@section('content')
<div class="card overflow-hidden p-0">
    <h2 class="font-display text-lg font-bold p-5 pb-3">Cashbook Entries</h2>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
            <tr><th class="p-3 text-left">Date</th><th class="p-3 text-left">Voucher</th><th class="p-3 text-left">Head</th><th class="p-3 text-center">Type</th><th class="p-3 text-right">Amount</th><th class="p-3 text-left">Narration</th></tr>
        </thead>
        <tbody>
        @forelse ($entries as $e)
            <tr class="border-t border-slate-100 dark:border-slate-800">
                <td class="p-3">{{ $e->entry_date->format('d M Y') }}</td>
                <td class="p-3 font-mono text-xs">{{ $e->voucher_no }}</td>
                <td class="p-3">{{ $e->account_head }}</td>
                <td class="p-3 text-center"><span class="badge {{ $e->type === 'debit' ? 'badge-danger' : 'badge-success' }}">{{ strtoupper($e->type) }}</span></td>
                <td class="p-3 text-right font-bold">₹ {{ number_format($e->amount, 2) }}</td>
                <td class="p-3 text-xs">{{ $e->narration }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="p-12 text-center text-slate-500">No entries yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $entries->links() }}
@endsection
