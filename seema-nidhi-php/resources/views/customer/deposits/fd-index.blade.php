@extends('layouts.customer')
@section('title','Fixed Deposits')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between">
        <h1 class="font-display text-2xl font-bold">My Fixed Deposits</h1>
        <a href="{{ route('customer.fd.create') }}" class="btn-primary">+ Open FD</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse ($fds as $fd)
            <div class="card">
                <div class="flex justify-between items-start mb-3">
                    <div class="text-xs text-slate-500 font-mono">{{ $fd->fd_no }}</div>
                    <span class="badge-success">{{ ucfirst($fd->status) }}</span>
                </div>
                <div class="font-display text-2xl font-bold">₹ {{ number_format($fd->deposit_amount,0) }}</div>
                <div class="text-xs text-slate-500 mt-1">@ {{ $fd->interest_rate }}% · {{ $fd->tenure_months }} months</div>
                <hr class="my-4 border-slate-200 dark:border-slate-700">
                <div class="text-xs text-slate-500">Maturity</div>
                <div class="text-lg font-bold text-emerald-600">₹ {{ number_format($fd->maturity_amount,0) }}</div>
                <div class="text-xs text-slate-500 mt-1">on {{ $fd->maturity_date->format('d M Y') }}</div>
                <a href="{{ route('customer.fd.certificate', $fd) }}" target="_blank" class="text-xs text-brand-500 font-semibold mt-3 inline-block">Download Certificate →</a>
            </div>
        @empty
            <div class="card sm:col-span-2 lg:col-span-3 text-center py-12">
                <p class="text-slate-500">No FDs yet. <a href="{{ route('customer.fd.create') }}" class="text-brand-500 font-semibold">Open your first FD →</a></p>
            </div>
        @endforelse
    </div>
    {{ $fds->links() }}
</div>
@endsection
