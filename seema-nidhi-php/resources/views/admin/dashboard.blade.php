@extends('layouts.admin')
@section('page_title','Dashboard')

@section('content')
<div class="space-y-6">

    <h1 class="font-display text-3xl font-bold">Welcome back, {{ Auth::user()->name }}</h1>

    {{-- KPI grid --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        @php
            $cards = [
                ['Total Customers', $kpis['total_customers'], 'from-blue-500 to-indigo-500'],
                ['Total Loans',     $kpis['total_loans'],     'from-emerald-500 to-teal-500'],
                ['Active Loans',    $kpis['active_loans'],    'from-amber-500 to-orange-500'],
                ['Overdue Loans',   $kpis['overdue_loans'],   'from-rose-500 to-red-500'],
                ['FD Accounts',     $kpis['fd_accounts'],     'from-purple-500 to-pink-500'],
            ];
        @endphp
        @foreach ($cards as [$label,$val,$grad])
            <div class="card">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br {{ $grad }} mb-3"></div>
                <div class="text-xs text-slate-500 uppercase">{{ $label }}</div>
                <div class="font-display text-3xl font-extrabold mt-1"><span x-data x-counter="{{ (int)$val }}">0</span></div>
            </div>
        @endforeach
    </div>

    {{-- Money KPIs --}}
    <div class="grid sm:grid-cols-3 gap-4">
        <div class="card bg-gradient-to-br from-emerald-500 to-teal-500 text-white border-0">
            <div class="text-xs uppercase opacity-80">Total Collection</div>
            <div class="font-display text-3xl font-extrabold mt-2">₹ {{ number_format($kpis['total_collected'], 0) }}</div>
        </div>
        <div class="card bg-gradient-to-br from-brand-500 to-indigo-600 text-white border-0">
            <div class="text-xs uppercase opacity-80">Total Disbursement</div>
            <div class="font-display text-3xl font-extrabold mt-2">₹ {{ number_format($kpis['total_disbursed'], 0) }}</div>
        </div>
        <div class="card bg-gradient-to-br from-amber-500 to-orange-500 text-white border-0">
            <div class="text-xs uppercase opacity-80">FD Holdings</div>
            <div class="font-display text-3xl font-extrabold mt-2">₹ {{ number_format($kpis['fd_amount'], 0) }}</div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="grid lg:grid-cols-2 gap-6">
        <div class="card">
            <h2 class="font-display text-lg font-bold mb-4">Monthly Collection</h2>
            <canvas id="collectionChart" height="120"></canvas>
        </div>
        <div class="card">
            <h2 class="font-display text-lg font-bold mb-4">Loan Growth</h2>
            <canvas id="growthChart" height="120"></canvas>
        </div>
    </div>

    {{-- Pending applications --}}
    <div class="card overflow-hidden p-0">
        <div class="flex items-center justify-between p-5 pb-3">
            <h2 class="font-display text-lg font-bold">Pending Applications</h2>
            <a href="{{ route('admin.loans.index') }}?status=submitted" class="text-sm text-brand-500">View all →</a>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
                <tr><th class="p-3 text-left">Application</th><th class="p-3 text-left">Customer</th><th class="p-3 text-left">Type</th><th class="p-3 text-right">Amount</th><th class="p-3 text-center">Status</th><th class="p-3"></th></tr>
            </thead>
            <tbody>
            @forelse ($pending as $l)
                <tr class="border-t border-slate-100 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800/30">
                    <td class="p-3 font-mono text-xs">{{ $l->application_no }}</td>
                    <td class="p-3">{{ $l->user->name ?? $l->user->mobile_number }}</td>
                    <td class="p-3 capitalize">{{ $l->loan_type }}</td>
                    <td class="p-3 text-right">₹ {{ number_format($l->requested_amount) }}</td>
                    <td class="p-3 text-center"><span class="{{ $l->statusBadgeClass() }}">{{ $l->statusLabel() }}</span></td>
                    <td class="p-3 text-right"><a href="{{ route('admin.loans.show', $l) }}" class="text-brand-500 font-semibold">Review →</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8 text-center text-slate-500">No pending applications 🎉</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
const monthly = @json($monthly);
const growth  = @json($loanGrowth);

new Chart(document.getElementById('collectionChart'), {
    type: 'line',
    data: {
        labels: monthly.map(m => m.label),
        datasets: [{
            label: 'Collection (₹)',
            data: monthly.map(m => m.total),
            borderColor: '#2563EB',
            backgroundColor: 'rgba(37,99,235,0.15)',
            fill: true,
            tension: 0.35,
        }],
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

new Chart(document.getElementById('growthChart'), {
    type: 'bar',
    data: {
        labels: growth.map(g => g.label),
        datasets: [{
            label: 'Loans',
            data: growth.map(g => g.total),
            backgroundColor: '#10B981',
            borderRadius: 6,
        }],
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
@endpush
@endsection
