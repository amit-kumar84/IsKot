<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmiPayment;
use App\Models\EmiSchedule;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EmiApiController extends Controller
{
    public function schedule(Request $r)
    {
        return EmiSchedule::whereHas('application', fn($q) => $q->where('user_id', $r->user()->id))
            ->orderBy('due_date')->paginate(50);
    }

    public function pay(int $id, Request $r)
    {
        $emi = EmiSchedule::with('application')->findOrFail($id);
        abort_if($emi->application->user_id !== $r->user()->id, 403);
        abort_if($emi->status === 'paid', 422, 'Already paid');

        EmiPayment::create([
            'emi_schedule_id' => $emi->id,
            'user_id'         => $r->user()->id,
            'amount'          => $emi->total_due,
            'payment_mode'    => $r->mode ?? 'online',
            'reference_no'    => 'TX-'.Str::upper(Str::random(10)),
            'gateway'         => 'api',
            'status'          => 'success',
            'paid_at'         => now(),
        ]);
        $emi->update(['paid_amount' => $emi->total_due, 'status' => 'paid', 'paid_at' => now()]);

        Transaction::create([
            'txn_no'         => 'TX-'.Str::upper(Str::random(12)),
            'user_id'        => $r->user()->id,
            'type'           => 'debit',
            'category'       => 'emi',
            'amount'         => $emi->total_due,
            'reference_type' => EmiSchedule::class,
            'reference_id'   => $emi->id,
            'description'    => "EMI #{$emi->installment_no}",
        ]);
        return response()->json(['ok' => true, 'emi' => $emi]);
    }
}
