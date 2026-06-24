<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use App\Models\LoanReference;
use App\Services\AuditService;
use App\Services\CreditScoreEngine;
use App\Services\EmiCalculator;
use App\Services\NotificationService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Auth::user()->loans()->latest()->paginate(10);
        return view('customer.loans.index', compact('loans'));
    }

    public function create(Request $request)
    {
        $step = (int) $request->query('step', 1);
        return view('customer.loans.create', compact('step'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'loan_type'         => ['required','in:personal,gold,property,business,emergency'],
            'requested_amount'  => ['required','numeric','min:5000','max:5000000'],
            'tenure_months'     => ['required','integer','min:3','max:120'],
            'purpose'           => ['nullable','string','max:500'],

            'first_name'        => ['required','string','max:80'],
            'middle_name'       => ['nullable','string','max:80'],
            'last_name'         => ['required','string','max:80'],
            'father_name'       => ['nullable','string','max:80'],
            'dob'               => ['required','date','before:today'],
            'gender'            => ['required','in:male,female,other'],
            'marital_status'    => ['nullable','in:single,married,divorced,widowed'],

            'aadhaar_number'    => ['required','digits:12'],
            'pan_number'        => ['required','regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/'],

            'address'           => ['required','string','max:255'],
            'city'              => ['required','string','max:80'],
            'state'             => ['required','string','max:80'],
            'pincode'           => ['required','digits:6'],

            'occupation_type'   => ['required','in:salaried,self_employed,business'],
            'employer_name'     => ['required','string','max:120'],
            'monthly_income'    => ['required','numeric','min:5000'],
            'years_in_job'      => ['required','integer','min:0','max:60'],

            'bank_account_holder' => ['required','string','max:120'],
            'bank_account_number' => ['required','string','max:30'],
            'bank_ifsc'           => ['required','regex:/^[A-Z]{4}0[A-Z0-9]{6}$/'],
            'bank_name'           => ['required','string','max:80'],

            // References (we expect 2 — names_0/1, etc.)
            'reference_name'   => ['required','array','min:2'],
            'reference_mobile' => ['required','array','min:2'],
            'reference_relation' => ['required','array','min:2'],

            // Uploads (optional during draft)
            'photo'           => ['nullable','file','mimes:jpg,jpeg,png','max:2048'],
            'aadhaar_front'   => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:4096'],
            'aadhaar_back'    => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:4096'],
            'pan_doc'         => ['nullable','file','mimes:jpg,jpeg,png,pdf','max:4096'],
            'signature'       => ['nullable','file','mimes:jpg,jpeg,png','max:1024'],
        ]);

        $user = Auth::user();

        // Save / update profile
        $profile = $user->profile()->updateOrCreate(['user_id' => $user->id], collect($data)->only([
            'first_name','middle_name','last_name','father_name','dob','gender','marital_status',
            'aadhaar_number','pan_number','address','city','state','pincode',
            'occupation_type','employer_name','monthly_income','years_in_job',
            'bank_account_holder','bank_account_number','bank_ifsc','bank_name',
        ])->toArray());

        // Document uploads
        foreach (['photo','aadhaar_front','aadhaar_back','pan_doc','signature'] as $field) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store("kyc/{$user->id}", 'public');
                $col = match ($field) {
                    'photo'         => 'photo_path',
                    'aadhaar_front' => 'aadhaar_front_path',
                    'aadhaar_back'  => 'aadhaar_back_path',
                    'pan_doc'       => 'pan_path',
                    'signature'     => 'signature_path',
                };
                $profile->update([$col => $path]);
            }
        }

        // Create loan application
        $appNo = 'SNL-LN-'.now()->format('Y').'-'.str_pad((string) (LoanApplication::max('id') + 1), 6, '0', STR_PAD_LEFT);

        $loan = LoanApplication::create([
            'application_no'     => $appNo,
            'user_id'            => $user->id,
            'loan_type'          => $data['loan_type'],
            'requested_amount'   => $data['requested_amount'],
            'tenure_months'      => $data['tenure_months'],
            'purpose'            => $data['purpose'] ?? null,
            'applicant_snapshot' => $profile->fresh()->toArray(),
            'status'             => 'submitted',
            'submitted_at'       => now(),
        ]);

        $loan->transitionTo('submitted', $user->id, 'Customer submitted application');

        // Save references
        foreach ($data['reference_name'] as $i => $name) {
            LoanReference::create([
                'loan_application_id' => $loan->id,
                'name'         => $name,
                'mobile_number'=> $data['reference_mobile'][$i] ?? '',
                'relationship' => $data['reference_relation'][$i] ?? '',
            ]);
        }

        // Risk scoring
        $score = CreditScoreEngine::compute($user, $loan);
        $loan->update(['risk_score' => $score]);
        $user->update(['credit_score' => $score]);

        NotificationService::send(
            $user,
            'Loan Application Submitted',
            "Your application $appNo has been received. We will review it shortly.",
            'LOAN_SUBMITTED',
            ['inapp','sms']
        );

        AuditService::log('LOAN_SUBMITTED', LoanApplication::class, $loan->id);

        return redirect()->route('customer.loans.show', $loan)
            ->with('success', "Application $appNo submitted successfully!");
    }

    public function show(LoanApplication $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);
        $loan->load('offer','agreement','emiSchedule','references','documents');
        return view('customer.loans.show', compact('loan'));
    }

    public function acceptOffer(LoanApplication $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);
        abort_unless($loan->offer && $loan->offer->status === 'pending', 400, 'No pending offer.');

        $loan->offer->update(['status' => 'accepted', 'responded_at' => now()]);
        $loan->transitionTo('offer_accepted', Auth::id());

        EmiCalculator::generateSchedule($loan, $loan->offer);

        NotificationService::send(Auth::user(), 'Offer Accepted', "You've accepted the offer for {$loan->application_no}. Please sign the agreement.", 'OFFER_ACCEPTED', ['inapp','sms']);
        AuditService::log('OFFER_ACCEPTED', LoanApplication::class, $loan->id);

        return back()->with('success', 'Offer accepted. Please proceed to sign the agreement.');
    }

    public function rejectOffer(LoanApplication $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);
        $loan->offer?->update(['status' => 'rejected', 'responded_at' => now()]);
        $loan->transitionTo('offer_rejected', Auth::id());
        return back()->with('success', 'Offer rejected.');
    }

    public function signAgreement(Request $request, LoanApplication $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);

        $loan->agreement()->updateOrCreate(
            ['loan_application_id' => $loan->id],
            [
                'agreement_no'      => 'SNL-AGR-'.now()->format('Y').'-'.Str::random(6),
                'digitally_signed'  => true,
                'signed_at'         => now(),
                'signature_ip'      => $request->ip(),
            ]
        );
        $loan->transitionTo('agreement_signed', Auth::id());
        return back()->with('success', 'Agreement digitally signed!');
    }

    public function agreementPdf(LoanApplication $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);
        $pdf = Pdf::loadView('pdf.loan-agreement', ['loan' => $loan->load('user.profile','offer','agreement')]);
        return $pdf->stream("Agreement-{$loan->application_no}.pdf");
    }

    public function videoKyc(LoanApplication $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);
        return view('customer.loans.video-kyc', compact('loan'));
    }

    public function storeVideoKyc(Request $request, LoanApplication $loan)
    {
        abort_if($loan->user_id !== Auth::id(), 403);
        $request->validate([
            'selfie' => ['required','file','mimes:jpg,jpeg,png','max:2048'],
            'video'  => ['nullable','file','mimes:mp4,webm,mov','max:30720'],
        ]);

        $selfie = $request->file('selfie')->store("video-kyc/{$loan->id}", 'public');
        $video  = $request->hasFile('video') ? $request->file('video')->store("video-kyc/{$loan->id}", 'public') : null;

        $loan->update(['selfie_path' => $selfie, 'video_kyc_path' => $video]);
        $loan->transitionTo('video_kyc', Auth::id(), 'Video KYC uploaded');

        return redirect()->route('customer.loans.show', $loan)->with('success','Video KYC submitted for review.');
    }
}
