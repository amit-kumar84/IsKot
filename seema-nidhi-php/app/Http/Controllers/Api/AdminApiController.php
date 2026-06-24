<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminApiController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'customers'  => User::where('role','customer')->count(),
            'loans'      => LoanApplication::count(),
            'collected'  => Transaction::where('type','credit')->sum('amount'),
            'disbursed'  => Transaction::where('category','disbursement')->sum('amount'),
        ]);
    }

    public function loans(Request $r)
    {
        return LoanApplication::with('user.profile','offer')
            ->when($r->status, fn($q,$s) => $q->where('status',$s))
            ->latest()->paginate(20);
    }

    public function approveLoan(LoanApplication $loan, Request $r)
    {
        $loan->transitionTo('approved', $r->user()->id);
        return response()->json(['ok' => true]);
    }

    public function rejectLoan(LoanApplication $loan, Request $r)
    {
        $loan->update(['rejection_reason' => $r->reason]);
        $loan->transitionTo('rejected', $r->user()->id, $r->reason);
        return response()->json(['ok' => true]);
    }

    public function disburse(LoanApplication $loan, Request $r)
    {
        Transaction::create([
            'txn_no'   => 'TX-'.Str::upper(Str::random(12)),
            'user_id'  => $loan->user_id,
            'type'     => 'credit',
            'category' => 'disbursement',
            'amount'   => $loan->offer->disbursement_amount,
            'status'   => 'success',
        ]);
        $loan->update(['disbursed_at' => now()]);
        $loan->transitionTo('disbursed', $r->user()->id);
        $loan->transitionTo('active', $r->user()->id);
        return response()->json(['ok' => true]);
    }
}
