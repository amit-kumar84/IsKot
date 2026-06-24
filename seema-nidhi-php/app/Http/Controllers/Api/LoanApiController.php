<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use App\Services\EmiCalculator;
use Illuminate\Http\Request;

class LoanApiController extends Controller
{
    public function index(Request $r)
    {
        return $r->user()->loans()->with('offer')->latest()->paginate(20);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'loan_type'        => ['required','in:personal,gold,property,business,emergency'],
            'requested_amount' => ['required','numeric','min:5000'],
            'tenure_months'    => ['required','integer','min:3','max:120'],
            'purpose'          => ['nullable','string'],
        ]);
        $loan = $r->user()->loans()->create(array_merge($data, [
            'application_no' => 'SNL-LN-API-'.now()->format('YmdHis'),
            'status'         => 'submitted',
            'submitted_at'   => now(),
        ]));
        return response()->json(['ok' => true, 'loan' => $loan], 201);
    }

    public function show(LoanApplication $loan, Request $r)
    {
        abort_if($loan->user_id !== $r->user()->id, 403);
        return $loan->load('offer','agreement','emiSchedule','documents','references');
    }

    public function acceptOffer(LoanApplication $loan, Request $r)
    {
        abort_if($loan->user_id !== $r->user()->id, 403);
        abort_unless($loan->offer && $loan->offer->status === 'pending', 400);
        $loan->offer->update(['status' => 'accepted', 'responded_at' => now()]);
        $loan->transitionTo('offer_accepted', $r->user()->id);
        EmiCalculator::generateSchedule($loan, $loan->offer);
        return response()->json(['ok' => true, 'loan' => $loan->fresh('emiSchedule')]);
    }
}
