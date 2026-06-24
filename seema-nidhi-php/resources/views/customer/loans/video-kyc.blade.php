@extends('layouts.customer')
@section('title','Video KYC')

@section('content')
<div class="max-w-2xl mx-auto card">
    <h1 class="font-display text-2xl font-bold mb-2">Video KYC</h1>
    <p class="text-sm text-slate-600 dark:text-slate-300 mb-6">Upload a live selfie. Optional: record a short 15-30 sec video saying your name and the loan amount you applied for.</p>

    <form method="POST" action="{{ route('customer.loans.video-kyc.store', $loan) }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        <div>
            <label class="label">Live Selfie *</label>
            <input type="file" name="selfie" accept="image/*" capture="user" required class="input">
        </div>
        <div>
            <label class="label">Video Recording (optional)</label>
            <input type="file" name="video" accept="video/*" capture="user" class="input">
        </div>
        <button class="btn-primary w-full">Submit for Verification →</button>
    </form>
</div>
@endsection
