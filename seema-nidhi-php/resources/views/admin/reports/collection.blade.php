@extends('layouts.admin')
@section('page_title','Collection Report')

@section('content')
<div class="space-y-6">
    <form method="GET" class="card flex flex-wrap gap-3 items-end">
        <div><label class="label">From</label><input type="date" name="from" value="{{ $from }}" class="input"></div>
        <div><label class="label">To</label><input type="date" name="to" value="{{ $to }}" class="input"></div>
        <button class="btn-primary">Filter</button>
        <a href="{{ route('admin.reports.export','collection') }}" class="btn-ghost">Export CSV</a>
    </form>

    <div class="card">
        <div class="text-xs text-slate-500 uppercase">Total Collected</div>
        <div class="font-display text-3xl font-extrabold text-emerald-500">₹ {{ number_format($total, 2) }}</div>
    </div>

    <div class="card overflow-hidden p-0">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
                <tr><th class="p-3 text-left">Date</th><th class="p-3 text-left">TXN No</th><th class="p-3 text-left">User</th><th class="p-3">Category</th><th class="p-3 text-right">Amount</th></tr>
            </thead>
            <tbody>
            @foreach ($rows as $r)
                <tr class="border-t border-slate-100 dark:border-slate-800">
                    <td class="p-3">{{ $r->created_at->format('d M, H:i') }}</td>
                    <td class="p-3 font-mono text-xs">{{ $r->txn_no }}</td>
                    <td class="p-3">{{ $r->user?->mobile_number }}</td>
                    <td class="p-3 capitalize">{{ str_replace('_',' ',$r->category) }}</td>
                    <td class="p-3 text-right font-bold">₹ {{ number_format($r->amount, 2) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $rows->links() }}
</div>
@endsection
