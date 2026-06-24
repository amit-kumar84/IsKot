@extends('layouts.admin')
@section('page_title','Fixed Deposits')

@section('content')
<div class="card p-0 overflow-hidden">
    <h2 class="font-display text-lg font-bold p-5 pb-3">All Fixed Deposits</h2>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
            <tr><th class="p-3 text-left">FD No</th><th class="p-3 text-left">Customer</th><th class="p-3 text-right">Amount</th><th class="p-3 text-right">Rate</th><th class="p-3 text-right">Maturity</th><th class="p-3 text-center">Status</th></tr>
        </thead>
        <tbody>
        @foreach ($items as $fd)
            <tr class="border-t border-slate-100 dark:border-slate-800">
                <td class="p-3 font-mono text-xs">{{ $fd->fd_no }}</td>
                <td class="p-3">{{ $fd->user->name ?? $fd->user->mobile_number }}</td>
                <td class="p-3 text-right">₹ {{ number_format($fd->deposit_amount) }}</td>
                <td class="p-3 text-right">{{ $fd->interest_rate }}%</td>
                <td class="p-3 text-right">{{ $fd->maturity_date->format('d M Y') }}</td>
                <td class="p-3 text-center"><span class="badge-success">{{ ucfirst($fd->status) }}</span></td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $items->links() }}
@endsection
