@extends('layouts.base')

@section('body')
<div class="min-h-screen flex">

    <aside class="hidden lg:flex lg:flex-col fixed top-0 left-0 h-screen w-64 bg-slate-900 text-slate-100 z-30">
        <div class="p-5 border-b border-slate-800 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-emerald-500 flex items-center justify-center font-display font-bold">S</div>
            <div>
                <div class="font-display font-bold">Seema Nidhi</div>
                <div class="text-[10px] text-slate-400 uppercase tracking-wider">Admin Console</div>
            </div>
        </div>
        <nav class="p-4 space-y-1 flex-1 overflow-y-auto">
            @php $r = request()->route()->getName(); @endphp
            @php
                $links = [
                    ['admin.dashboard',      'Dashboard',          'M3 12l2-2 7-7 7 7 2 2v9a1 1 0 01-1 1h-4v-6h-6v6H4a1 1 0 01-1-1v-9z'],
                    ['admin.loans.index',    'Loan Applications',  'M4 4h12v12H4z'],
                    ['admin.customers.index','Customers',          'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ['admin.fd.index',       'Fixed Deposits',     'M12 8v4l3 3'],
                    ['admin.rd.index',       'Recurring Deposits', 'M3 10h18'],
                    ['admin.savings.index',  'Savings Accounts',   'M17 9V7a2 2 0 00-2-2H5'],
                    ['admin.reports.index',  'Reports',            'M9 19V6l12-3v13'],
                    ['admin.accounting.cashbook','Accounting',     'M3 8h18M3 12h18M3 16h18'],
                    ['admin.staff.index',    'Staff & Roles',      'M17 20h5v-2a3 3 0 00-5.356-1.857'],
                ];
            @endphp
            @foreach ($links as [$name, $label, $icon])
                <a href="{{ route($name) }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ $r === $name || str_starts_with($r, str_replace('.index','',$name)) ? 'bg-brand-500 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}"/></svg>
                    {{ $label }}
                </a>
            @endforeach
        </nav>
        <div class="p-4 border-t border-slate-800">
            <div class="text-xs text-slate-400 mb-2">{{ Auth::user()?->name }} ({{ Auth::user()?->role }})</div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="w-full px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-sm font-semibold">Logout</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 lg:ml-64">
        <header class="sticky top-0 z-20 glass border-b border-white/30 dark:border-slate-800/60 px-6 py-3 flex items-center justify-between">
            <div class="font-display font-bold">@yield('page_title','Admin')</div>
            <button onclick="toggleDark()" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            </button>
        </header>
        <main class="p-6 lg:p-8">@yield('content')</main>
    </div>
</div>
@endsection
