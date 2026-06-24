@extends('layouts.base')

@section('title', 'Seema Nidhi Limited — Smart Banking, Simplified')

@section('body')
<div class="hero-gradient min-h-screen">

    {{-- Navbar --}}
    <nav class="glass sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between py-3">
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-brand-500 to-emerald-500 flex items-center justify-center text-white font-display font-bold text-xl shadow-glow">S</div>
                <div>
                    <div class="font-display font-bold text-lg leading-tight">Seema Nidhi</div>
                    <div class="text-[10px] text-slate-500 dark:text-slate-400 uppercase tracking-widest">Limited · Bijnor, UP</div>
                </div>
            </a>
            <div class="flex items-center gap-2">
                <button onclick="toggleDark()" class="p-2 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800" title="Toggle theme">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>
                <a href="{{ route('admin.login') }}" class="btn-ghost hidden sm:inline-flex">Admin Login</a>
                <a href="{{ route('login') }}" class="btn-primary">Login</a>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-16 lg:pt-20 lg:pb-24 grid lg:grid-cols-2 gap-12 items-center">
        <div class="animate-slide-up">
            <span class="badge-info mb-5 inline-flex">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                Trusted by 10,000+ members across UP
            </span>
            <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.05] tracking-tight">
                Banking that <span class="bg-gradient-to-r from-brand-500 to-emerald-500 bg-clip-text text-transparent">grows</span> with you.
            </h1>
            <p class="mt-6 text-base lg:text-lg text-slate-600 dark:text-slate-300 max-w-xl">
                Loans, Fixed Deposits, Recurring Deposits and Savings — all in one secure, modern mobile-first portal.
                Built for the members of <strong>Seema Nidhi Limited</strong>.
            </p>
            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="{{ route('login') }}" class="btn-primary text-base">Get Started — Login with Mobile</a>
                <a href="#features" class="btn-ghost text-base">Explore Products</a>
            </div>
            <div class="mt-10 grid grid-cols-3 gap-4 max-w-md">
                <div class="text-center">
                    <div class="font-display text-2xl font-bold text-brand-500" x-data x-counter="10000">0</div>
                    <div class="text-xs text-slate-500">Active Members</div>
                </div>
                <div class="text-center">
                    <div class="font-display text-2xl font-bold text-emerald-500">8.5%</div>
                    <div class="text-xs text-slate-500">FD Interest p.a.</div>
                </div>
                <div class="text-center">
                    <div class="font-display text-2xl font-bold text-amber-500">₹50L</div>
                    <div class="text-xs text-slate-500">Max Loan</div>
                </div>
            </div>
        </div>

        {{-- Mock app card --}}
        <div class="relative animate-fade-in">
            <div class="card max-w-sm mx-auto bg-gradient-to-br from-brand-900 via-brand-700 to-emerald-600 text-white border-0 shadow-glow">
                <div class="flex items-center justify-between mb-6">
                    <div class="text-xs uppercase tracking-widest opacity-70">My Account</div>
                    <div class="text-xs">SNL-2025-000001</div>
                </div>
                <div class="text-3xl font-display font-bold">₹ <span x-data x-counter="125400">0</span></div>
                <div class="text-xs opacity-70 mt-1">Total Balance · across all products</div>
                <div class="grid grid-cols-3 gap-2 mt-6 text-center text-xs">
                    <div class="bg-white/10 backdrop-blur rounded-xl py-3">FD<br><span class="font-bold text-base">₹50K</span></div>
                    <div class="bg-white/10 backdrop-blur rounded-xl py-3">Savings<br><span class="font-bold text-base">₹12K</span></div>
                    <div class="bg-white/10 backdrop-blur rounded-xl py-3">RD<br><span class="font-bold text-base">₹3K/mo</span></div>
                </div>
                <button class="mt-6 w-full bg-white text-brand-700 rounded-xl py-3 font-semibold text-sm">Open Dashboard →</button>
            </div>
        </div>
    </section>

    {{-- Features --}}
    <section id="features" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="font-display text-3xl font-bold text-center mb-12">Everything you need, in one app</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ([
                ['Loans',         'Personal, Gold, Property, Business loans starting at 11.5% p.a.', 'from-blue-500 to-indigo-500'],
                ['Fixed Deposit', 'Earn up to 8.5% interest with flexible tenures.',                  'from-emerald-500 to-teal-500'],
                ['Recurring Deposit','Save monthly and watch your money grow.',                       'from-amber-500 to-orange-500'],
                ['Savings',       'Open a savings account in 2 minutes. No paperwork.',              'from-purple-500 to-pink-500'],
            ] as [$title, $desc, $grad])
                <div class="card hover:-translate-y-1 transition-transform">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $grad }} mb-4"></div>
                    <h3 class="font-bold text-lg">{{ $title }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-300 mt-2">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Footer --}}
    <footer class="mt-16 border-t border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col sm:flex-row justify-between gap-3 text-sm text-slate-500">
            <div>© {{ date('Y') }} Seema Nidhi Limited · CIN: U64990UP2023PLN179877</div>
            <div>Bijnor, Uttar Pradesh, India</div>
        </div>
    </footer>
</div>
@endsection
