@extends('layouts.base')

@section('body')
<div class="min-h-screen">

    {{-- Sidebar (desktop) --}}
    <aside class="hidden lg:block fixed top-0 left-0 h-screen w-64 glass border-r border-white/30 dark:border-slate-800/60 z-30">
        <div class="p-5 border-b border-white/30 dark:border-slate-800/60 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-emerald-500 flex items-center justify-center text-white font-display font-bold text-lg shadow-glow">S</div>
            <div>
                <div class="font-display font-bold text-base">Seema Nidhi</div>
                <div class="text-[10px] text-slate-500 dark:text-slate-400 uppercase tracking-wider">Customer Portal</div>
            </div>
        </div>

        <nav class="p-4 space-y-1">
            @php $r = request()->route()->getName(); @endphp
            <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.dashboard') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>
            <a href="{{ route('customer.loans.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.loans') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                Loans
            </a>
            <a href="{{ route('customer.emi.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.emi') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                EMI Schedule
            </a>
            <a href="{{ route('customer.fd.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.fd') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Fixed Deposit
            </a>
            <a href="{{ route('customer.rd.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.rd') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                Recurring Deposit
            </a>
            <a href="{{ route('customer.savings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.savings') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                Savings
            </a>
            <a href="{{ route('customer.notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.notifications') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                Notifications
            </a>
            <a href="{{ route('customer.profile') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ str_starts_with($r,'customer.profile') ? 'bg-brand-500 text-white shadow-glow' : 'hover:bg-white/60 dark:hover:bg-slate-800/60' }} text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                My Profile
            </a>
        </nav>

        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-white/30 dark:border-slate-800/60">
            <form method="POST" action="{{ route('auth.logout') }}">
                @csrf
                <button class="btn-ghost w-full">Logout</button>
            </form>
        </div>
    </aside>

    {{-- Topbar (mobile) --}}
    <header class="lg:hidden glass sticky top-0 z-30 flex items-center justify-between px-4 py-3 border-b border-white/30 dark:border-slate-800/60">
        <div class="flex items-center gap-2">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-brand-500 to-emerald-500 flex items-center justify-center text-white font-display font-bold">S</div>
            <div class="font-display font-bold">Seema Nidhi</div>
        </div>
        <button onclick="toggleDark()" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        </button>
    </header>

    <main class="lg:ml-64 p-4 sm:p-6 lg:p-8 pb-24 lg:pb-8">
        @yield('content')
    </main>

    {{-- Mobile bottom nav --}}
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-30 glass border-t border-white/30 dark:border-slate-800/60 grid grid-cols-5 px-2 py-2">
        <a href="{{ route('customer.dashboard') }}"  class="flex flex-col items-center gap-0.5 py-1 text-xs {{ request()->routeIs('customer.dashboard') ? 'text-brand-500' : 'text-slate-500' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
            Home
        </a>
        <a href="{{ route('customer.loans.index') }}" class="flex flex-col items-center gap-0.5 py-1 text-xs {{ request()->routeIs('customer.loans.*') ? 'text-brand-500' : 'text-slate-500' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm3 8a1 1 0 100-2 1 1 0 000 2zm6-1a1 1 0 11-2 0 1 1 0 012 0z" clip-rule="evenodd"/></svg>
            Loans
        </a>
        <a href="{{ route('customer.loans.create') }}" class="flex flex-col items-center gap-0.5 py-1 text-xs">
            <span class="w-10 h-10 -mt-4 rounded-full bg-brand-500 text-white flex items-center justify-center shadow-glow">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            </span>
            Apply
        </a>
        <a href="{{ route('customer.fd.index') }}" class="flex flex-col items-center gap-0.5 py-1 text-xs {{ request()->routeIs('customer.fd.*') ? 'text-brand-500' : 'text-slate-500' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
            FD
        </a>
        <a href="{{ route('customer.profile') }}" class="flex flex-col items-center gap-0.5 py-1 text-xs {{ request()->routeIs('customer.profile') ? 'text-brand-500' : 'text-slate-500' }}">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
            Me
        </a>
    </nav>
</div>
@endsection
