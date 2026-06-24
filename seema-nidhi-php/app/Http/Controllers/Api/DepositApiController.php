<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FdAccount;
use App\Models\RdAccount;
use App\Services\DepositCalculator;
use Illuminate\Http\Request;

class DepositApiController extends Controller
{
    public function createFd(Request $r)
    {
        $data = $r->validate([
            'deposit_amount' => ['required','numeric','min:1000'],
            'tenure_months'  => ['required','integer','min:6'],
        ]);
        $rate = 7.5;
        $maturity = DepositCalculator::fdMaturity($data['deposit_amount'], $rate, $data['tenure_months']);
        $fd = FdAccount::create([
            'fd_no'           => 'SNL-FD-API-'.now()->format('YmdHis'),
            'user_id'         => $r->user()->id,
            'deposit_amount'  => $data['deposit_amount'],
            'tenure_months'   => $data['tenure_months'],
            'interest_rate'   => $rate,
            'maturity_amount' => $maturity,
            'start_date'      => now(),
            'maturity_date'   => now()->addMonths($data['tenure_months']),
            'status'          => 'active',
        ]);
        return response()->json(['ok' => true, 'fd' => $fd], 201);
    }

    public function createRd(Request $r)
    {
        $data = $r->validate([
            'monthly_installment' => ['required','numeric','min:500'],
            'tenure_months'       => ['required','integer','min:6'],
        ]);
        $rate = 7.5;
        $maturity = DepositCalculator::rdMaturity($data['monthly_installment'], $rate, $data['tenure_months']);
        $rd = RdAccount::create([
            'rd_no'              => 'SNL-RD-API-'.now()->format('YmdHis'),
            'user_id'            => $r->user()->id,
            'monthly_installment'=> $data['monthly_installment'],
            'tenure_months'      => $data['tenure_months'],
            'interest_rate'      => $rate,
            'maturity_amount'    => $maturity,
            'start_date'         => now(),
            'maturity_date'      => now()->addMonths($data['tenure_months']),
            'status'             => 'active',
        ]);
        return response()->json(['ok' => true, 'rd' => $rd], 201);
    }

    public function transactions(Request $r)
    {
        return $r->user()->transactions()->latest()->paginate(30);
    }
}
