@extends('layouts.customer')
@section('title','Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Greeting --}}
    <div class="flex items-center justify-between animate-fade-in">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold">Hi {{ $user->profile?->first_name ?? $user->name ?? 'there' }} 👋</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Customer ID: <span class="font-mono">{{ $user->customer_id }}</span> · {{ $user->profile?->branch_code ?? 'SNL-HO' }}</p>
        </div>
        <div class="hidden sm:block">
            <a href="{{ route('customer.loans.create') }}" class="btn-primary">+ Apply for Loan</a>
        </div>
    </div>

    {{-- KPI cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $kpis = [
                ['Total Savings',  '₹ ', $stats['total_savings'],   'from-emerald-500 to-teal-500'],
                ['Active Loans',    '',  $stats['active_loans'],     'from-blue-500 to-indigo-500'],
                ['FD Amount',      '₹ ', $stats['fd_amount'],        'from-amber-500 to-orange-500'],
                ['EMI Due',        '₹ ', $stats['emi_due'],          'from-rose-500 to-red-500'],
            ];
        @endphp
        @foreach ($kpis as [$label, $prefix, $val, $grad])
            <div class="kpi-card animate-slide-up">
                <div class="w-10 h-10 rounded-lg bg-gradient-to-br {{ $grad }} mb-3 opacity-90"></div>
                <div class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-wide">{{ $label }}</div>
                <div class="font-display text-2xl font-bold mt-1">{{ $prefix }}<span x-data x-counter="{{ (int) $val }}">0</span></div>
            </div>
        @endforeach
    </div>

    {{-- Two-column area --}}
    <div class="grid lg:grid-cols-3 gap-6">

        {{-- Quick actions --}}
        <div class="card lg:col-span-2">
            <h2 class="font-display font-bold text-lg mb-4">Quick Actions</h2>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                @foreach ([
                    ['Apply Loan',   'customer.loans.create', 'M12 6v6m0 0v6m0-6h6m-6 0H6',  'from-blue-500 to-indigo-500'],
                    ['Open FD',      'customer.fd.create',    'M12 8v4l3 3',                  'from-emerald-500 to-teal-500'],
                    ['Open RD',      'customer.rd.create',    'M3 10h18',                     'from-amber-500 to-orange-500'],
                    ['Savings',      'customer.savings.index','M17 9V7a2 2 0 00-2-2H5',      'from-purple-500 to-pink-500'],
                ] as [$name, $route, $icon, $grad])
                    <a href="{{ route($route) }}" class="group glass rounded-2xl p-4 text-center hover:-translate-y-0.5 transition">
                        <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-gradient-to-br {{ $grad }} flex items-center justify-center text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                        </div>
                        <div class="text-xs font-semibold">{{ $name }}</div>
                    </a>
                @endforeach
            </div>

            {{-- Profile completion --}}
            <div class="mt-6">
                <div class="flex justify-between text-xs text-slate-500 mb-1.5">
                    <span>Profile Completion</span>
                    <span class="font-semibold">{{ $stats['profile_complete'] }}%</span>
                </div>
                <div class="w-full h-2 bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-brand-500 to-emerald-500 rounded-full transition-all duration-700" style="width: {{ $stats['profile_complete'] }}%"></div>
                </div>
            </div>
        </div>

        {{-- Credit score --}}
        <div class="card">
            <div class="text-xs text-slate-500 uppercase tracking-wider mb-2">Credit Score</div>
            <div class="font-display text-5xl font-extrabold bg-gradient-to-r from-emerald-500 to-brand-500 bg-clip-text text-transparent">
                {{ $stats['credit_score'] }}
            </div>
            <div class="text-xs text-slate-500 mt-1">out of 900 · Excellent</div>
            <div class="mt-4 h-2 rounded-full bg-slate-200 dark:bg-slate-800 overflow-hidden">
                <div class="h-full bg-gradient-to-r from-rose-500 via-amber-500 to-emerald-500" style="width: {{ min(100, ($stats['credit_score'] / 900) * 100) }}%"></div>
            </div>
            <a href="#" class="text-xs text-brand-500 mt-3 inline-block">View report →</a>
        </div>
    </div>

    {{-- Recent loans & upcoming EMI --}}
    <div class="grid lg:grid-cols-2 gap-6">

        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-display font-bold text-lg">Recent Loans</h2>
                <a href="{{ route('customer.loans.index') }}" class="text-xs text-brand-500">View all →</a>
            </div>
            @forelse ($recentLoans as $l)
                <a href="{{ route('customer.loans.show', $l) }}" class="flex justify-between items-center py-3 border-b border-slate-100 dark:border-slate-800 last:border-0 hover:bg-slate-50 dark:hover:bg-slate-800/50 rounded-lg px-2 transition">
                    <div>
                        <div class="font-semibold text-sm">{{ $l->application_no }}</div>
                        <div class="text-xs text-slate-500 capitalize">{{ $l->loan_type }} · ₹{{ number_format($l->requested_amount) }}</div>
                    </div>
                    <span class="{{ $l->statusBadgeClass() }}">{{ $l->statusLabel() }}</span>
                </a>
            @empty
                <p class="text-sm text-slate-500 text-center py-8">No loan applications yet.<br><a href="{{ route('customer.loans.create') }}" class="text-brand-500 font-semibold">Apply for your first loan →</a></p>
            @endforelse
        </div>

        <div class="card">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-display font-bold text-lg">Upcoming EMI</h2>
                <a href="{{ route('customer.emi.index') }}" class="text-xs text-brand-500">All EMI →</a>
            </div>
            @forelse ($upcomingEmi as $e)
                <div class="flex justify-between items-center py-3 border-b border-slate-100 dark:border-slate-800 last:border-0">
                    <div>
                        <div class="font-semibold text-sm">EMI #{{ $e->installment_no }}</div>
                        <div class="text-xs text-slate-500">Due {{ \Carbon\Carbon::parse($e->due_date)->format('d M Y') }}</div>
                    </div>
                    <div class="font-bold">₹ {{ number_format($e->total_due, 0) }}</div>
                </div>
            @empty
                <p class="text-sm text-slate-500 text-center py-8">No upcoming EMIs 🎉</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
