<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>FD Certificate — {{ $fd->fd_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { background: linear-gradient(135deg, #2563EB, #10B981); color: white; padding: 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; }
        .body  { padding: 30px; }
        .amount { text-align: center; margin: 20px 0; }
        .amount .val { font-size: 36px; font-weight: bold; color: #10B981; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        td { padding: 10px; border-bottom: 1px solid #e2e8f0; }
        td.label { color: #64748b; font-size: 11px; text-transform: uppercase; width: 40%; }
        td.value { font-weight: bold; }
        .footer { text-align: center; font-size: 10px; color: #64748b; margin-top: 30px; padding: 20px; border-top: 1px solid #cbd5e1; }
    </style>
</head>
<body>

<div class="header">
    <h1>FIXED DEPOSIT CERTIFICATE</h1>
    <div style="margin-top:6px; font-size: 14px;">SEEMA NIDHI LIMITED</div>
    <div style="font-size:11px; opacity:0.8;">CIN U64990UP2023PLN179877 · Bijnor, UP</div>
</div>

<div class="body">
    <div class="amount">
        <div style="color:#64748b; font-size:11px; text-transform:uppercase;">Maturity Amount</div>
        <div class="val">₹ {{ number_format($fd->maturity_amount, 2) }}</div>
    </div>

    <table>
        <tr><td class="label">FD Number</td><td class="value">{{ $fd->fd_no }}</td></tr>
        <tr><td class="label">Depositor</td><td class="value">{{ $fd->user->profile?->fullName() ?: $fd->user->name }}</td></tr>
        <tr><td class="label">Customer ID</td><td class="value">{{ $fd->user->customer_id }}</td></tr>
        <tr><td class="label">Deposit Amount</td><td class="value">₹ {{ number_format($fd->deposit_amount, 2) }}</td></tr>
        <tr><td class="label">Interest Rate (p.a.)</td><td class="value">{{ $fd->interest_rate }}%</td></tr>
        <tr><td class="label">Tenure</td><td class="value">{{ $fd->tenure_months }} months</td></tr>
        <tr><td class="label">Start Date</td><td class="value">{{ $fd->start_date->format('d M Y') }}</td></tr>
        <tr><td class="label">Maturity Date</td><td class="value">{{ $fd->maturity_date->format('d M Y') }}</td></tr>
        @if ($fd->nominee_name)
            <tr><td class="label">Nominee</td><td class="value">{{ $fd->nominee_name }} ({{ $fd->nominee_relation }})</td></tr>
        @endif
    </table>
</div>

<div class="footer">
    This is a system-generated certificate and does not require a physical signature.<br>
    For queries, contact +91-XXXXXXXXXX or visit your nearest Seema Nidhi branch.
</div>

</body>
</html>
