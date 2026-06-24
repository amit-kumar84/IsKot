<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccountingEntry;
use App\Models\Transaction;

class AccountingController extends Controller
{
    public function cashbook()
    {
        $entries = AccountingEntry::with('creator')->latest('entry_date')->paginate(30);
        return view('admin.accounting.cashbook', compact('entries'));
    }

    public function ledger()
    {
        $heads = AccountingEntry::select('account_head')
            ->selectRaw("SUM(CASE WHEN type='debit' THEN amount ELSE 0 END) as debit_total")
            ->selectRaw("SUM(CASE WHEN type='credit' THEN amount ELSE 0 END) as credit_total")
            ->groupBy('account_head')->get();
        return view('admin.accounting.ledger', compact('heads'));
    }

    public function pnl()
    {
        $income  = Transaction::where('category','interest')->sum('amount')
                 + Transaction::where('category','fee')->sum('amount');
        $expense = Transaction::where('category','disbursement')->sum('amount');
        $profit  = $income - $expense;
        return view('admin.accounting.pnl', compact('income','expense','profit'));
    }
}
