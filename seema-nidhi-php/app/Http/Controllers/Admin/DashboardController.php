<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FdAccount;
use App\Models\LoanApplication;
use App\Models\RdAccount;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            'total_customers' => User::where('role','customer')->count(),
            'total_loans'     => LoanApplication::count(),
            'active_loans'    => LoanApplication::whereIn('status',['active','disbursed'])->count(),
            'closed_loans'    => LoanApplication::where('status','closed')->count(),
            'overdue_loans'   => LoanApplication::whereHas('emiSchedule', fn($q) => $q->where('status','overdue'))->count(),
            'fd_accounts'     => FdAccount::where('status','active')->count(),
            'rd_accounts'     => RdAccount::where('status','active')->count(),
            'total_collected' => Transaction::where('type','credit')->sum('amount'),
            'total_disbursed' => Transaction::where('category','disbursement')->sum('amount'),
            'fd_amount'       => FdAccount::where('status','active')->sum('deposit_amount'),
        ];

        // Monthly chart data (last 12 months)
        $monthly = DB::table('transactions')
            ->select(DB::raw("DATE_FORMAT(created_at,'%b %Y') as label"), DB::raw('SUM(amount) as total'))
            ->where('created_at', '>=', now()->subMonths(12))
            ->where('type', 'credit')
            ->groupBy('label')
            ->orderByRaw('MIN(created_at)')
            ->get();

        $loanGrowth = DB::table('loan_applications')
            ->select(DB::raw("DATE_FORMAT(created_at,'%b') as label"), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('label')
            ->orderByRaw('MIN(created_at)')
            ->get();

        $pending = LoanApplication::whereIn('status',['submitted','kyc_verification','credit_verification','field_verification','video_kyc'])
            ->with('user')->latest()->limit(8)->get();

        return view('admin.dashboard', compact('kpis','monthly','loanGrowth','pending'));
    }
}
