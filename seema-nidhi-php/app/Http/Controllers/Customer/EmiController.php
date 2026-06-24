<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\EmiPayment;
use App\Models\EmiSchedule;
use App\Models\Transaction;
use App\Services\EmiCalculator;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmiController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $emis = EmiSchedule::query()
            ->whereHas('application', fn($q) => $q->where('user_id', $userId))
            ->with('application')
            ->orderBy('due_date')
            ->paginate(20);

        return view('customer.emi.index', compact('emis'));
    }

    public function pay(Request $request, EmiSchedule $emi)
    {
        $emi->load('application');
        abort_if($emi->application->user_id !== Auth::id(), 403);

        if ($emi->status === 'paid') return back()->withErrors(['emi'=>'EMI already paid.']);

        $penalty = EmiCalculator::penaltyFor($emi);
        $total   = $emi->total_due + $penalty;

        DB::transaction(function () use ($emi, $total, $penalty) {
            EmiPayment::create([
                'emi_schedule_id' => $emi->id,
                'user_id'         => Auth::id(),
                'amount'          => $total,
                'payment_mode'    => 'online',
                'reference_no'    => 'TXN-'.Str::upper(Str::random(10)),
                'gateway'         => 'mock',
                'status'          => 'success',
                'paid_at'         => now(),
            ]);

            Transaction::create([
                'txn_no'         => 'TX-'.Str::upper(Str::random(12)),
                'user_id'        => Auth::id(),
                'type'           => 'debit',
                'category'       => 'emi',
                'amount'         => $total,
                'reference_type' => EmiSchedule::class,
                'reference_id'   => $emi->id,
                'description'    => "EMI payment for {$emi->application->application_no}",
                'status'         => 'success',
            ]);

            $emi->update([
                'paid_amount'    => $total,
                'penalty_amount' => $penalty,
                'paid_at'        => now(),
                'status'         => 'paid',
            ]);
        });

        NotificationService::send(
            Auth::user(),
            'EMI Paid',
            "Your EMI of ₹".number_format($total, 2)." has been received. Thank you!",
            'EMI_PAID',
            ['inapp','sms']
        );

        return back()->with('success', "EMI paid successfully!");
    }
}
