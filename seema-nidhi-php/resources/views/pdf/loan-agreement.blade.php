<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Loan Agreement — {{ $loan->application_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; line-height: 1.6; }
        h1, h2 { font-family: serif; color: #0F172A; }
        h1 { text-align: center; font-size: 24px; margin: 0; }
        .header { border-bottom: 3px solid #2563EB; padding-bottom: 12px; margin-bottom: 20px; }
        .meta  { font-size: 11px; color: #64748b; margin-top: 4px; }
        .grid  { width: 100%; }
        .grid td { padding: 5px 8px; vertical-align: top; }
        .label { color: #64748b; font-size: 10px; text-transform: uppercase; letter-spacing: 0.04em; }
        .value { font-weight: bold; }
        .box   { border: 1px solid #cbd5e1; border-radius: 6px; padding: 12px; margin: 10px 0; background: #f8fafc; }
        table.terms { width: 100%; border-collapse: collapse; margin: 14px 0; }
        table.terms td, table.terms th { border: 1px solid #cbd5e1; padding: 7px 10px; font-size: 11px; }
        table.terms th { background: #2563EB; color: white; text-align: left; }
        .signature { margin-top: 60px; }
        .footer { text-align: center; font-size: 10px; color: #64748b; margin-top: 50px; border-top: 1px solid #cbd5e1; padding-top: 10px; }
    </style>
</head>
<body>

<div class="header">
    <h1>SEEMA NIDHI LIMITED</h1>
    <div style="text-align:center;" class="meta">CIN: U64990UP2023PLN179877 · Bijnor, Uttar Pradesh · India</div>
    <h2 style="text-align:center; margin-top: 18px;">LOAN AGREEMENT</h2>
    <div style="text-align:center;" class="meta">Agreement No: {{ $loan->agreement?->agreement_no ?? 'PENDING' }} · Application No: {{ $loan->application_no }}</div>
</div>

<p>This Loan Agreement ("Agreement") is made and executed on <strong>{{ now()->format('d F Y') }}</strong> at Bijnor, Uttar Pradesh between:</p>

<div class="box">
    <strong>LENDER:</strong> Seema Nidhi Limited, a Nidhi company incorporated under the Companies Act 2013, having its registered office at Bijnor, Uttar Pradesh (hereinafter referred to as "the Company").
</div>

<div class="box">
    <strong>BORROWER:</strong> {{ $loan->user->profile?->fullName() ?: $loan->user->name }}<br>
    Mobile: +91 {{ $loan->user->mobile_number }} · Customer ID: {{ $loan->user->customer_id }}<br>
    Address: {{ $loan->user->profile?->address }}, {{ $loan->user->profile?->city }} - {{ $loan->user->profile?->pincode }}<br>
    PAN: {{ $loan->user->profile?->pan_number }} · Aadhaar: XXXX-XXXX-{{ substr($loan->user->profile?->aadhaar_number ?? '0000', -4) }}
</div>

<h2>1. LOAN PARTICULARS</h2>
<table class="terms">
    <tr><th>Particular</th><th>Detail</th></tr>
    <tr><td>Loan Type</td><td style="text-transform:capitalize;">{{ $loan->loan_type }}</td></tr>
    <tr><td>Sanctioned Amount</td><td><strong>₹ {{ number_format($loan->offer->approved_amount, 2) }}</strong></td></tr>
    <tr><td>Interest Rate (p.a.)</td><td>{{ $loan->offer->interest_rate }}%</td></tr>
    <tr><td>Tenure</td><td>{{ $loan->offer->tenure_months }} months</td></tr>
    <tr><td>EMI Amount</td><td><strong>₹ {{ number_format($loan->offer->emi_amount, 2) }}</strong></td></tr>
    <tr><td>Processing Fee</td><td>₹ {{ number_format($loan->offer->processing_fee, 2) }}</td></tr>
    <tr><td>Documentation Fee</td><td>₹ {{ number_format($loan->offer->documentation_fee, 2) }}</td></tr>
    <tr><td>Disbursement Amount</td><td>₹ {{ number_format($loan->offer->disbursement_amount, 2) }}</td></tr>
    <tr><td>Total Interest</td><td>₹ {{ number_format($loan->offer->total_interest, 2) }}</td></tr>
    <tr><td>Total Payable</td><td><strong>₹ {{ number_format($loan->offer->total_payable, 2) }}</strong></td></tr>
    <tr><td>Loan Start Date</td><td>{{ $loan->offer->start_date->format('d M Y') }}</td></tr>
    <tr><td>Loan End Date</td><td>{{ $loan->offer->end_date->format('d M Y') }}</td></tr>
    <tr><td>Late Payment Charges</td><td>₹ {{ number_format($loan->offer->late_fee_per_day, 2) }} per day</td></tr>
</table>

<h2>2. TERMS AND CONDITIONS</h2>
<ol>
    <li>The Borrower agrees to repay the loan via monthly EMI on or before the due date.</li>
    <li>Interest is calculated on reducing balance method.</li>
    <li>In case of delay in EMI payment, late fees as specified above will be charged.</li>
    <li>The Borrower agrees that all KYC documents and information provided are true and accurate.</li>
    <li>The Lender reserves the right to recall the loan in case of any material breach of this Agreement.</li>
    <li>Prepayment is allowed after 6 months with a foreclosure charge of 2% of outstanding principal.</li>
    <li>This Agreement shall be governed by the laws of India and subject to the jurisdiction of courts at Bijnor, Uttar Pradesh.</li>
</ol>

<h2>3. DECLARATION & DIGITAL ACCEPTANCE</h2>
<p>I, the undersigned Borrower, hereby confirm that I have read, understood and agree to all terms above. I have digitally accepted this Agreement on the Seema Nidhi platform.</p>

<table class="grid signature">
    <tr>
        <td style="width:50%;">
            <strong>For Seema Nidhi Limited</strong><br><br><br>
            ____________________________<br>
            <span class="meta">Authorised Signatory</span>
        </td>
        <td style="width:50%; text-align:right;">
            <strong>Borrower</strong><br>
            @if ($loan->agreement?->digitally_signed)
                <em style="color:#10B981;">✓ Digitally Signed on {{ $loan->agreement->signed_at->format('d M Y, H:i') }}</em><br>
                <span class="meta">IP: {{ $loan->agreement->signature_ip }}</span><br><br>
            @else
                <span class="meta">[ Pending digital signature ]</span><br><br>
            @endif
            ____________________________<br>
            <span class="meta">{{ $loan->user->profile?->fullName() ?: $loan->user->name }}</span>
        </td>
    </tr>
</table>

<div class="footer">
    Seema Nidhi Limited · CIN U64990UP2023PLN179877 · This is a system-generated document.
</div>

</body>
</html>
