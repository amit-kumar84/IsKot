<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $customers = User::where('role','customer')
            ->with('profile')
            ->when($request->q, fn($q,$s) => $q->where(fn($w) =>
                $w->where('mobile_number','like',"%$s%")
                  ->orWhere('customer_id','like',"%$s%")
                  ->orWhereHas('profile', fn($p) =>
                      $p->where('aadhaar_number','like',"%$s%")
                        ->orWhere('pan_number','like',"%$s%"))
            ))
            ->latest()->paginate(20);
        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $user)
    {
        abort_unless($user->role === 'customer', 404);
        $user->load('profile','loans.offer','fds','rds','savingsAccounts','transactions','notifications');
        return view('admin.customers.show', compact('user'));
    }

    public function block(Request $request, User $user)
    {
        $user->update(['status' => $user->status === 'blocked' ? 'active' : 'blocked']);
        return back()->with('success', "Customer status: {$user->status}");
    }
}
