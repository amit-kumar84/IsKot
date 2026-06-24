<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FdAccount;
use App\Models\LoanApplication;
use App\Models\LoanOffer;
use App\Models\RdAccount;
use App\Models\SavingsAccount;
use App\Models\Transaction;
use App\Services\AuditService;
use App\Services\EmiCalculator;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    public function index(Request $request)
    {
        $loans = LoanApplication::query()
            ->with('user.profile')
            ->when($request->status,   fn($q,$s) => $q->where('status', $s))
            ->when($request->loan_type,fn($q,$t) => $q->where('loan_type', $t))
            ->when($request->search,   fn($q,$s) => $q->where('application_no','like',"%$s%")
                ->orWhereHas('user', fn($u) => $u->where('mobile_number','like',"%$s%")->orWhere('name','like',"%$s%")))
            ->latest()
            ->paginate(20);
        return view('admin.loans.index', compact('loans'));
    }

    public function show(LoanApplication $loan)
    {
        $loan->load('user.profile','documents','references','offer','agreement','emiSchedule');
        return view('admin.loans.show', compact('loan'));
    }

    public function verifyKyc(LoanApplication $loan)
    {
        $loan->transitionTo('credit_verification', Auth::id(), 'KYC verified');
        AuditService::log('KYC_VERIFIED', LoanApplication::class, $loan->id);
        NotificationService::send($loan->user,'KYC Verified',"KYC for {$loan->application_no} verified.",'KYC_OK',['inapp','sms']);
        return back()->with('success','KYC verified.');
    }

    public function creditCheck(LoanApplication $loan)
    {
        $loan->transitionTo('field_verification', Auth::id(), 'Credit check passed');
        return back()->with('success','Credit verification completed.');
    }

    public function fieldVerify(Request $request, LoanApplication $loan)
    {
        $loan->update([
            'field_verifier'     => Auth::user()->name,
            'field_geo'          => ['lat' => $request->lat, 'lng' => $request->lng],
            'field_notes'        => $request->notes,
            'field_verified_at'  => now(),
        ]);
        $loan->transitionTo('video_kyc', Auth::id(), 'Field verification done');
        return back()->with('success','Field verification complete.');
    }

    public function approveVideo(LoanApplication $loan)
    {
        $loan->update(['video_kyc_verified_at' => now()]);
        $loan->transitionTo('approved', Auth::id(), 'Video KYC approved');
        NotificationService::send($loan->user,'Loan Approved',"Congrats! Your loan {$loan->application_no} is approved.",'LOAN_APPROVED',['inapp','sms']);
        return back()->with('success','Video KYC approved & loan moved to Approved.');
    }

    public function generateOffer(Request $request, LoanApplication $loan)
    {
        $data = $request->validate([
            'approved_amount'  => ['required','numeric','min:5000'],
            'interest_rate'    => ['required','numeric','min:5','max:36'],
            'tenure_months'    => ['required','integer','min:3','max:120'],
            'processing_fee'   => ['nullable','numeric','min:0'],
            'documentation_fee'=> ['nullable','numeric','min:0'],
            'insurance_fee'    => ['nullable','numeric','min:0'],
        ]);

        $summary = EmiCalculator::summary(
            $data['approved_amount'],
            $data['interest_rate'],
            $data['tenure_months'],
            $data['processing_fee']    ?? 0,
            $data['documentation_fee'] ?? 0,
            $data['insurance_fee']     ?? 0,
        );

        $loan->offer()->updateOrCreate(
            ['loan_application_id' => $loan->id, 'status' => 'pending'],
            array_merge($data, [
                'emi_amount'          => $summary['emi'],
                'disbursement_amount' => $summary['disbursement_amount'],
                'total_interest'      => $summary['total_interest'],
                'total_payable'       => $summary['total_payable'],
                'start_date'          => now()->addDays(7),
                'end_date'            => now()->addDays(7)->addMonths($data['tenure_months']),
                'offered_at'          => now(),
            ])
        );

        $loan->update(['interest_rate' => $data['interest_rate']]);
        $loan->transitionTo('offer_generated', Auth::id(), 'Offer generated');
        NotificationService::send($loan->user,'Loan Offer Ready',"Offer for {$loan->application_no} is ready. Please review & accept.",'OFFER',['inapp','sms','whatsapp']);

        return back()->with('success','Offer generated and sent to customer.');
    }

    public function approve(LoanApplication $loan)
    {
        $loan->update(['approved_at' => now()]);
        $loan->transitionTo('approved', Auth::id());
        return back()->with('success','Loan approved.');
    }

    public function reject(Request $request, LoanApplication $loan)
    {
        $loan->update(['rejection_reason' => $request->reason ?? 'Not specified']);
        $loan->transitionTo('rejected', Auth::id(), $request->reason);
        NotificationService::send($loan->user,'Loan Rejected',"Sorry — your application {$loan->application_no} was rejected.",'LOAN_REJECTED',['inapp','sms']);
        return back()->with('success','Loan rejected.');
    }

    public function disburse(LoanApplication $loan)
    {
        abort_unless($loan->status === 'agreement_signed', 400, 'Sign agreement before disbursement.');

        Transaction::create([
            'txn_no'         => 'TX-'.Str::upper(Str::random(12)),
            'user_id'        => $loan->user_id,
            'type'           => 'credit',
            'category'       => 'disbursement',
            'amount'         => $loan->offer->disbursement_amount,
            'reference_type' => LoanApplication::class,
            'reference_id'   => $loan->id,
            'description'    => "Loan disbursement for {$loan->application_no}",
            'status'         => 'success',
        ]);

        $loan->update(['disbursed_at' => now()]);
        $loan->transitionTo('disbursed', Auth::id());
        $loan->transitionTo('active', Auth::id());

        NotificationService::send($loan->user,'Loan Disbursed',"₹".number_format($loan->offer->disbursement_amount,2)." has been credited to your bank.",'DISBURSED',['inapp','sms','whatsapp']);

        return back()->with('success','Loan disbursed successfully.');
    }

    /* ---------- Deposits listings ---------- */
    public function fdIndex()      { return view('admin.deposits-fd',      ['items' => FdAccount::with('user')->latest()->paginate(20)]); }
    public function rdIndex()      { return view('admin.deposits-rd',      ['items' => RdAccount::with('user')->latest()->paginate(20)]); }
    public function savingsIndex() { return view('admin.deposits-savings', ['items' => SavingsAccount::with('user')->latest()->paginate(20)]); }
}
