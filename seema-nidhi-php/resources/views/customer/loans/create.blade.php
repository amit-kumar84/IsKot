@extends('layouts.customer')
@section('title','Apply for Loan')

@section('content')
<div class="max-w-4xl mx-auto" x-data="loanForm()">

    {{-- Stepper --}}
    <div class="card mb-6">
        <div class="flex items-center justify-between flex-wrap gap-3">
            @foreach (['Loan Details','Personal','KYC','Employment','References','Bank','Documents','Review'] as $idx => $label)
                <div class="flex items-center gap-2 flex-1 min-w-[60px]">
                    <div :class="step >= {{ $idx + 1 }} ? (step > {{ $idx + 1 }} ? 'step-dot done' : 'step-dot active') : 'step-dot pending'">{{ $idx + 1 }}</div>
                    <div class="hidden sm:block text-xs font-semibold">{{ $label }}</div>
                    @if ($idx < 7)<div class="hidden sm:flex flex-1 h-0.5 bg-slate-200 dark:bg-slate-700"></div>@endif
                </div>
            @endforeach
        </div>
    </div>

    <form method="POST" action="{{ route('customer.loans.store') }}" enctype="multipart/form-data" class="card space-y-6">
        @csrf

        {{-- STEP 1: LOAN DETAILS --}}
        <div x-show="step === 1" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">Tell us about the loan you need</h2>
            <div>
                <label class="label">Loan Type</label>
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                    @foreach (['personal' => 'Personal', 'gold' => 'Gold', 'property' => 'Property', 'business' => 'Business', 'emergency' => 'Emergency'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="loan_type" value="{{ $val }}" class="peer sr-only" {{ $loop->first ? 'checked' : '' }} required>
                            <div class="px-3 py-3 rounded-xl text-center border-2 border-slate-200 dark:border-slate-700 peer-checked:border-brand-500 peer-checked:bg-brand-50 dark:peer-checked:bg-brand-500/10 text-sm font-semibold">{{ $label }}</div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Requested Amount (₹)</label>
                    <input name="requested_amount" type="number" min="5000" max="5000000" required class="input" placeholder="e.g. 200000" />
                </div>
                <div>
                    <label class="label">Tenure (months)</label>
                    <input name="tenure_months" type="number" min="3" max="120" required class="input" placeholder="e.g. 24" />
                </div>
            </div>
            <div>
                <label class="label">Purpose of Loan</label>
                <textarea name="purpose" rows="2" class="input" placeholder="Brief reason"></textarea>
            </div>
        </div>

        {{-- STEP 2: PERSONAL --}}
        <div x-show="step === 2" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">Personal Details</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                <div><label class="label">First Name</label><input name="first_name" required class="input"></div>
                <div><label class="label">Middle Name</label><input name="middle_name" class="input"></div>
                <div><label class="label">Last Name</label><input name="last_name" required class="input"></div>
                <div><label class="label">Father's Name</label><input name="father_name" class="input"></div>
                <div><label class="label">Date of Birth</label><input type="date" name="dob" required class="input"></div>
                <div>
                    <label class="label">Gender</label>
                    <select name="gender" required class="input">
                        <option value="">Select</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="label">Marital Status</label>
                    <select name="marital_status" class="input">
                        <option value="">Select</option><option value="single">Single</option><option value="married">Married</option><option value="divorced">Divorced</option><option value="widowed">Widowed</option>
                    </select>
                </div>
            </div>
            <h3 class="font-semibold mt-6">Address</h3>
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2"><label class="label">Address</label><textarea name="address" required rows="2" class="input"></textarea></div>
                <div><label class="label">City</label><input name="city" required class="input"></div>
                <div><label class="label">State</label><input name="state" required class="input" value="Uttar Pradesh"></div>
                <div><label class="label">PIN Code</label><input name="pincode" required maxlength="6" pattern="\d{6}" class="input"></div>
            </div>
        </div>

        {{-- STEP 3: KYC --}}
        <div x-show="step === 3" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">KYC Details</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="label">Aadhaar Number</label><input name="aadhaar_number" required maxlength="12" pattern="\d{12}" class="input"></div>
                <div><label class="label">PAN Number</label><input name="pan_number" required pattern="[A-Z]{5}[0-9]{4}[A-Z]" style="text-transform:uppercase" class="input"></div>
            </div>
        </div>

        {{-- STEP 4: EMPLOYMENT --}}
        <div x-show="step === 4" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">Employment & Income</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="label">Occupation Type</label>
                    <select name="occupation_type" required class="input">
                        <option value="salaried">Salaried</option>
                        <option value="self_employed">Self Employed</option>
                        <option value="business">Business</option>
                    </select>
                </div>
                <div><label class="label">Employer / Business Name</label><input name="employer_name" required class="input"></div>
                <div><label class="label">Monthly Income (₹)</label><input type="number" name="monthly_income" required min="5000" class="input"></div>
                <div><label class="label">Years in Job/Business</label><input type="number" name="years_in_job" required min="0" max="60" class="input"></div>
            </div>
        </div>

        {{-- STEP 5: REFERENCES --}}
        <div x-show="step === 5" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">References (2 required)</h2>
            @for ($i = 0; $i < 2; $i++)
                <div class="card bg-slate-50/50 dark:bg-slate-800/40 space-y-3">
                    <div class="font-semibold">Reference {{ $i + 1 }}</div>
                    <div class="grid sm:grid-cols-3 gap-3">
                        <div><label class="label">Name</label><input name="reference_name[]" required class="input"></div>
                        <div><label class="label">Mobile</label><input name="reference_mobile[]" required maxlength="10" pattern="[6-9]\d{9}" class="input"></div>
                        <div><label class="label">Relationship</label><input name="reference_relation[]" required class="input" placeholder="e.g. Friend"></div>
                    </div>
                </div>
            @endfor
        </div>

        {{-- STEP 6: BANK --}}
        <div x-show="step === 6" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">Bank Details</h2>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="label">Account Holder Name</label><input name="bank_account_holder" required class="input"></div>
                <div><label class="label">Bank Name</label><input name="bank_name" required class="input"></div>
                <div><label class="label">Account Number</label><input name="bank_account_number" required class="input"></div>
                <div><label class="label">IFSC Code</label><input name="bank_ifsc" required pattern="[A-Z]{4}0[A-Z0-9]{6}" style="text-transform:uppercase" class="input"></div>
            </div>
        </div>

        {{-- STEP 7: DOCUMENTS --}}
        <div x-show="step === 7" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">Upload Documents</h2>
            <p class="text-sm text-slate-500">Max 4MB per file. Accepted: JPG, PNG, PDF.</p>
            <div class="grid sm:grid-cols-2 gap-4">
                <div><label class="label">Live Photo / Selfie</label><input type="file" name="photo" accept="image/*" class="input"></div>
                <div><label class="label">Signature</label><input type="file" name="signature" accept="image/*" class="input"></div>
                <div><label class="label">Aadhaar Front</label><input type="file" name="aadhaar_front" accept="image/*,.pdf" class="input"></div>
                <div><label class="label">Aadhaar Back</label><input type="file" name="aadhaar_back" accept="image/*,.pdf" class="input"></div>
                <div class="sm:col-span-2"><label class="label">PAN Card</label><input type="file" name="pan_doc" accept="image/*,.pdf" class="input"></div>
            </div>
        </div>

        {{-- STEP 8: REVIEW --}}
        <div x-show="step === 8" x-transition class="space-y-5">
            <h2 class="font-display text-xl font-bold">Review & Submit</h2>
            <div class="card bg-emerald-50 dark:bg-emerald-900/20 border-emerald-200 dark:border-emerald-800">
                <p class="text-sm">By submitting, you confirm all information is accurate. We'll verify your documents and contact you within 24-48 hours.</p>
            </div>
            <label class="flex items-start gap-3 cursor-pointer">
                <input type="checkbox" required class="mt-1 rounded text-brand-500">
                <span class="text-sm">I authorize <strong>Seema Nidhi Limited</strong> to verify my KYC documents and pull my credit history.</span>
            </label>
        </div>

        {{-- Navigation --}}
        <div class="flex justify-between pt-4 border-t border-slate-200 dark:border-slate-700">
            <button type="button" @click="prev()" x-show="step > 1" class="btn-ghost">← Back</button>
            <div class="ml-auto flex gap-2">
                <button type="button" @click="next()" x-show="step < 8" class="btn-primary">Next →</button>
                <button type="submit" x-show="step === 8" class="btn-success">Submit Application ✓</button>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function loanForm() {
    return {
        step: {{ $step }},
        next() { if (this.step < 8) this.step++; window.scrollTo({ top: 0, behavior: 'smooth' }); },
        prev() { if (this.step > 1) this.step--; window.scrollTo({ top: 0, behavior: 'smooth' }); },
    };
}
</script>
@endpush
@endsection
