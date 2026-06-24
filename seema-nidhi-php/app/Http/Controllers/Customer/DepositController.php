<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\FdAccount;
use App\Models\RdAccount;
use App\Models\SavingsAccount;
use App\Services\DepositCalculator;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DepositController extends Controller
{
    /* ---------- FD ---------- */
    public function fdIndex()
    {
        $fds = Auth::user()->fds()->latest()->paginate(15);
        return view('customer.deposits.fd-index', compact('fds'));
    }

    public function fdCreate() { return view('customer.deposits.fd-create'); }

    public function fdStore(Request $request)
    {
        $data = $request->validate([
            'deposit_amount'   => ['required','numeric','min:1000','max:5000000'],
            'tenure_months'    => ['required','integer','min:6','max:120'],
            'nominee_name'     => ['nullable','string','max:100'],
            'nominee_relation' => ['nullable','string','max:60'],
        ]);

        $rate = $this->fdRateForTenure($data['tenure_months']);
        $maturity = DepositCalculator::fdMaturity($data['deposit_amount'], $rate, $data['tenure_months']);

        $fd = FdAccount::create([
            'fd_no'           => 'SNL-FD-'.now()->format('Y').'-'.str_pad((string) (FdAccount::max('id') + 1), 6, '0', STR_PAD_LEFT),
            'user_id'         => Auth::id(),
            'deposit_amount'  => $data['deposit_amount'],
            'tenure_months'   => $data['tenure_months'],
            'interest_rate'   => $rate,
            'maturity_amount' => $maturity,
            'start_date'      => now(),
            'maturity_date'   => now()->addMonths($data['tenure_months']),
            'status'          => 'active',
            'nominee_name'    => $data['nominee_name'] ?? null,
            'nominee_relation'=> $data['nominee_relation'] ?? null,
        ]);

        NotificationService::send(Auth::user(), 'FD Opened', "FD {$fd->fd_no} opened with ₹".number_format($data['deposit_amount']), 'FD_OPENED', ['inapp','sms']);

        return redirect()->route('customer.fd.index')->with('success', "FD opened: {$fd->fd_no}");
    }

    public function fdCertificate(FdAccount $fd)
    {
        abort_if($fd->user_id !== Auth::id(), 403);
        $pdf = Pdf::loadView('pdf.fd-certificate', ['fd' => $fd->load('user.profile')]);
        return $pdf->stream("FD-{$fd->fd_no}.pdf");
    }

    /* ---------- RD ---------- */
    public function rdIndex()
    {
        $rds = Auth::user()->rds()->latest()->paginate(15);
        return view('customer.deposits.rd-index', compact('rds'));
    }

    public function rdCreate() { return view('customer.deposits.rd-create'); }

    public function rdStore(Request $request)
    {
        $data = $request->validate([
            'monthly_installment' => ['required','numeric','min:500','max:100000'],
            'tenure_months'       => ['required','integer','min:6','max:120'],
        ]);

        $rate = 7.5;
        $maturity = DepositCalculator::rdMaturity($data['monthly_installment'], $rate, $data['tenure_months']);

        $rd = RdAccount::create([
            'rd_no'              => 'SNL-RD-'.now()->format('Y').'-'.str_pad((string) (RdAccount::max('id') + 1), 6, '0', STR_PAD_LEFT),
            'user_id'            => Auth::id(),
            'monthly_installment'=> $data['monthly_installment'],
            'tenure_months'      => $data['tenure_months'],
            'interest_rate'      => $rate,
            'maturity_amount'    => $maturity,
            'start_date'         => now(),
            'maturity_date'      => now()->addMonths($data['tenure_months']),
            'status'             => 'active',
        ]);

        return redirect()->route('customer.rd.index')->with('success', "RD opened: {$rd->rd_no}");
    }

    /* ---------- Savings ---------- */
    public function savingsIndex()
    {
        $accounts = Auth::user()->savingsAccounts()->get();
        return view('customer.deposits.savings-index', compact('accounts'));
    }

    public function savingsOpen()
    {
        $sa = SavingsAccount::firstOrCreate(
            ['user_id' => Auth::id()],
            [
                'account_no'  => 'SNL-SA-'.now()->format('Y').'-'.str_pad((string) (SavingsAccount::max('id') + 1), 6, '0', STR_PAD_LEFT),
                'balance'     => 0,
                'opened_at'   => now(),
            ]
        );
        return back()->with('success', "Savings account {$sa->account_no} active.");
    }

    private function fdRateForTenure(int $months): float
    {
        return match (true) {
            $months >= 60 => 8.50,
            $months >= 36 => 8.00,
            $months >= 24 => 7.50,
            $months >= 12 => 7.00,
            default       => 6.50,
        };
    }
}
