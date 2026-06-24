<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('profile','loans','fds','rds','savingsAccounts');

        $stats = [
            'total_savings'   => $user->totalSavings(),
            'active_loans'    => $user->loans()->whereIn('status', ['active','disbursed'])->count(),
            'fd_amount'       => (float) $user->fds()->where('status', 'active')->sum('deposit_amount'),
            'rd_amount'       => (float) $user->rds()->where('status', 'active')->sum('monthly_installment'),
            'emi_due'         => (float) DB::table('emi_schedules')
                                    ->join('loan_applications', 'loan_applications.id', '=', 'emi_schedules.loan_application_id')
                                    ->where('loan_applications.user_id', $user->id)
                                    ->where('emi_schedules.status', 'pending')
                                    ->sum('emi_schedules.total_due'),
            'credit_score'    => $user->credit_score ?: 750,
            'profile_complete'=> $user->profile_completion ?: $this->calculateProfileCompletion($user),
        ];

        $recentLoans = $user->loans()->latest()->limit(3)->get();
        $upcomingEmi = DB::table('emi_schedules')
            ->join('loan_applications', 'loan_applications.id', '=', 'emi_schedules.loan_application_id')
            ->where('loan_applications.user_id', $user->id)
            ->where('emi_schedules.status', 'pending')
            ->orderBy('emi_schedules.due_date')
            ->select('emi_schedules.*')
            ->limit(5)
            ->get();

        return view('customer.dashboard', compact('user','stats','recentLoans','upcomingEmi'));
    }

    private function calculateProfileCompletion($user): int
    {
        $p = $user->profile;
        if (! $p) return 10;
        $fields = ['first_name','last_name','dob','aadhaar_number','pan_number','address','pincode','monthly_income','bank_account_number','bank_ifsc'];
        $filled = collect($fields)->filter(fn($f) => filled($p->$f))->count();
        return (int) round(($filled / count($fields)) * 100);
    }
}
