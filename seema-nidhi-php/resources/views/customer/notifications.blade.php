@extends('layouts.customer')
@section('title','Notifications')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">
    <h1 class="font-display text-2xl font-bold">Notifications</h1>
    <div class="card p-0 overflow-hidden">
        @forelse ($notifications as $n)
            <div class="flex items-start gap-4 p-4 border-b border-slate-100 dark:border-slate-800 last:border-0 {{ $n->is_read ? '' : 'bg-brand-50/40 dark:bg-brand-500/5' }}">
                <div class="w-10 h-10 rounded-full bg-brand-500/15 text-brand-500 flex items-center justify-center text-xs font-bold">{{ strtoupper(substr($n->event ?? 'N', 0, 2)) }}</div>
                <div class="flex-1">
                    <div class="font-semibold">{{ $n->title }}</div>
                    <div class="text-sm text-slate-600 dark:text-slate-300">{{ $n->body }}</div>
                    <div class="text-xs text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</div>
                </div>
            </div>
        @empty
            <div class="p-12 text-center text-slate-500">No notifications yet.</div>
        @endforelse
    </div>
    {{ $notifications->links() }}
</div>
@endsection
