@extends('layouts.admin')
@section('page_title','Reports')

@section('content')
<div class="space-y-6">
    <h1 class="font-display text-2xl font-bold">Reports & Analytics</h1>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach ([
            ['Collection',       'admin.reports.collection', 'Daily / Monthly collection',     'from-emerald-500 to-teal-500'],
            ['Loan Report',      'admin.reports.loan',       'All loan applications',          'from-brand-500 to-indigo-500'],
            ['Defaulter Report', 'admin.reports.defaulter',  'Customers with overdue EMI',     'from-rose-500 to-red-500'],
        ] as [$title, $route, $desc, $grad])
            <a href="{{ route($route) }}" class="card hover:-translate-y-0.5 transition">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br {{ $grad }} mb-3"></div>
                <div class="font-bold">{{ $title }}</div>
                <div class="text-xs text-slate-500 mt-1">{{ $desc }}</div>
            </a>
        @endforeach
    </div>

    <div class="card">
        <h2 class="font-display font-bold text-lg mb-3">Export Options</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.reports.export','collection') }}" class="btn-ghost">📊 Export Collection CSV</a>
            <a href="{{ route('admin.reports.export','loan') }}" class="btn-ghost">📊 Export Loans CSV</a>
        </div>
    </div>
</div>
@endsection
