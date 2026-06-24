@extends('layouts.admin')
@section('page_title','Add Staff')

@section('content')
<div class="max-w-xl mx-auto card">
    <h1 class="font-display text-2xl font-bold mb-6">Add Staff Member</h1>
    <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-4">
        @csrf
        <div><label class="label">Full Name</label><input name="name" required class="input"></div>
        <div><label class="label">Email</label><input type="email" name="email" required class="input"></div>
        <div><label class="label">Mobile</label><input name="mobile_number" maxlength="10" required class="input"></div>
        <div>
            <label class="label">Role</label>
            <select name="role" required class="input">
                <option value="manager">Manager</option>
                <option value="officer">Loan Officer</option>
                <option value="auditor">Auditor</option>
                <option value="recovery">Recovery Agent</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div><label class="label">Password</label><input type="password" name="password" required class="input" minlength="8"></div>
        <button class="btn-primary">Create Staff</button>
    </form>
</div>
@endsection
