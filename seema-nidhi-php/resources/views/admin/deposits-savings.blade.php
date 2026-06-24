@extends('layouts.admin')
@section('page_title','Savings Accounts')

@section('content')
<div class="card p-0 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
            <tr><th class="p-3 text-left">Account No</th><th class="p-3 text-left">Customer</th><th class="p-3 text-right">Balance</th><th class="p-3 text-center">Status</th><th class="p-3">Opened</th></tr>
        </thead>
        <tbody>
        @foreach ($items as $sa)
            <tr class="border-t border-slate-100 dark:border-slate-800">
                <td class="p-3 font-mono text-xs">{{ $sa->account_no }}</td>
                <td class="p-3">{{ $sa->user->name ?? $sa->user->mobile_number }}</td>
                <td class="p-3 text-right font-bold">₹ {{ number_format($sa->balance, 2) }}</td>
                <td class="p-3 text-center"><span class="badge-success">{{ ucfirst($sa->status) }}</span></td>
                <td class="p-3">{{ $sa->opened_at->format('d M Y') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $items->links() }}
@endsection
