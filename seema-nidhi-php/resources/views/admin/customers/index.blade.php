@extends('layouts.admin')
@section('page_title','Customers')

@section('content')
<div class="space-y-6">
    <form method="GET" class="card flex gap-3">
        <input name="q" value="{{ request('q') }}" placeholder="Search by mobile, customer ID, Aadhaar, PAN..." class="input flex-1">
        <button class="btn-primary">Search</button>
    </form>

    <div class="card p-0 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
                <tr><th class="p-3 text-left">Customer ID</th><th class="p-3 text-left">Mobile</th><th class="p-3 text-left">Name</th><th class="p-3 text-center">Score</th><th class="p-3 text-center">Status</th><th class="p-3"></th></tr>
            </thead>
            <tbody>
            @forelse ($customers as $c)
                <tr class="border-t border-slate-100 dark:border-slate-800">
                    <td class="p-3 font-mono">{{ $c->customer_id }}</td>
                    <td class="p-3">+91 {{ $c->mobile_number }}</td>
                    <td class="p-3">{{ $c->profile?->fullName() ?: $c->name ?: '—' }}</td>
                    <td class="p-3 text-center">{{ $c->credit_score }}</td>
                    <td class="p-3 text-center">
                        <span class="{{ $c->status === 'active' ? 'badge-success' : ($c->status === 'blocked' ? 'badge-danger' : 'badge-warning') }}">{{ ucfirst($c->status) }}</span>
                    </td>
                    <td class="p-3 text-right"><a href="{{ route('admin.customers.show',$c) }}" class="text-brand-500 font-semibold">View →</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-12 text-center text-slate-500">No customers found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $customers->links() }}
</div>
@endsection
