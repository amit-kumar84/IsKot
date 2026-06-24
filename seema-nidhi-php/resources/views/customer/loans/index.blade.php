@extends('layouts.customer')
@section('title','My Loans')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="font-display text-2xl font-bold">My Loans</h1>
        <a href="{{ route('customer.loans.create') }}" class="btn-primary">+ Apply New</a>
    </div>

    <div class="card overflow-hidden p-0">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50">
                <tr>
                    <th class="text-left p-4 font-semibold">Application No</th>
                    <th class="text-left p-4 font-semibold">Type</th>
                    <th class="text-right p-4 font-semibold">Amount</th>
                    <th class="text-center p-4 font-semibold">Tenure</th>
                    <th class="text-center p-4 font-semibold">Status</th>
                    <th class="text-center p-4 font-semibold">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($loans as $l)
                    <tr class="border-t border-slate-100 dark:border-slate-800 hover:bg-slate-50/50 dark:hover:bg-slate-800/30">
                        <td class="p-4 font-mono text-xs">{{ $l->application_no }}</td>
                        <td class="p-4 capitalize">{{ $l->loan_type }}</td>
                        <td class="p-4 text-right font-bold">₹ {{ number_format($l->requested_amount) }}</td>
                        <td class="p-4 text-center">{{ $l->tenure_months }}m</td>
                        <td class="p-4 text-center"><span class="{{ $l->statusBadgeClass() }}">{{ $l->statusLabel() }}</span></td>
                        <td class="p-4 text-center"><a href="{{ route('customer.loans.show',$l) }}" class="text-brand-500 font-semibold">View →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-12 text-center text-slate-500">No loans yet. <a href="{{ route('customer.loans.create') }}" class="text-brand-500 font-semibold">Apply now →</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $loans->links() }}
</div>
@endsection
