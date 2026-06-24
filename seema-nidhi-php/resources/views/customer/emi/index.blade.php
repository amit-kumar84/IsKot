@extends('layouts.customer')
@section('title','EMI Schedule')

@section('content')
<div class="space-y-6">
    <h1 class="font-display text-2xl font-bold">EMI Schedule</h1>

    <div class="card overflow-hidden p-0">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50">
                <tr><th class="p-3 text-left">Loan</th><th class="p-3 text-left">EMI #</th><th class="p-3 text-left">Due</th><th class="p-3 text-right">Amount</th><th class="p-3 text-center">Status</th><th class="p-3 text-center">Action</th></tr>
            </thead>
            <tbody>
            @forelse ($emis as $emi)
                <tr class="border-t border-slate-100 dark:border-slate-800">
                    <td class="p-3 font-mono text-xs">{{ $emi->application->application_no }}</td>
                    <td class="p-3">{{ $emi->installment_no }}</td>
                    <td class="p-3">{{ $emi->due_date->format('d M Y') }}</td>
                    <td class="p-3 text-right font-bold">₹ {{ number_format($emi->total_due, 2) }}</td>
                    <td class="p-3 text-center">
                        @if ($emi->status === 'paid') <span class="badge-success">Paid</span>
                        @elseif ($emi->isOverdue()) <span class="badge-danger">Overdue</span>
                        @else <span class="badge-warning">Pending</span>
                        @endif
                    </td>
                    <td class="p-3 text-center">
                        @if ($emi->status !== 'paid')
                            <form method="POST" action="{{ route('customer.emi.pay', $emi) }}">
                                @csrf
                                <button class="btn-primary !py-1.5 !px-3 text-xs">Pay Now</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-12 text-center text-slate-500">No EMIs scheduled.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $emis->links() }}
</div>
@endsection
