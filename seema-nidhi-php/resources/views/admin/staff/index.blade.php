@extends('layouts.admin')
@section('page_title','Staff & Roles')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between">
        <h1 class="font-display text-2xl font-bold">Staff Members</h1>
        <a href="{{ route('admin.staff.create') }}" class="btn-primary">+ Add Staff</a>
    </div>

    <div class="card p-0 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 dark:bg-slate-800/50 text-xs uppercase">
                <tr><th class="p-3 text-left">Name</th><th class="p-3 text-left">Email</th><th class="p-3 text-left">Mobile</th><th class="p-3 text-center">Role</th><th class="p-3 text-center">Status</th><th class="p-3"></th></tr>
            </thead>
            <tbody>
            @foreach ($staff as $s)
                <tr class="border-t border-slate-100 dark:border-slate-800">
                    <td class="p-3 font-semibold">{{ $s->name }}</td>
                    <td class="p-3">{{ $s->email }}</td>
                    <td class="p-3">{{ $s->mobile_number }}</td>
                    <td class="p-3 text-center"><span class="badge-info">{{ ucfirst($s->role) }}</span></td>
                    <td class="p-3 text-center"><span class="{{ $s->status === 'active' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($s->status) }}</span></td>
                    <td class="p-3 text-right">
                        <form method="POST" action="{{ route('admin.staff.destroy',$s) }}" class="inline" onsubmit="return confirm('Remove this staff?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 text-xs font-semibold">Remove</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    {{ $staff->links() }}
</div>
@endsection
