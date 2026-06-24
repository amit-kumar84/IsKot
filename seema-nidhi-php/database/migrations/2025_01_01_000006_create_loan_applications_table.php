<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_no')->unique();   // SNL-LN-2025-000001
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('loan_type', ['personal','gold','property','business','emergency'])->default('personal');
            $table->decimal('requested_amount', 14, 2);
            $table->integer('tenure_months');
            $table->decimal('interest_rate', 5, 2)->nullable();
            $table->text('purpose')->nullable();

            // Snapshot of profile for record
            $table->json('applicant_snapshot')->nullable();

            $table->enum('status', [
                'draft','submitted','kyc_verification','credit_verification',
                'field_verification','video_kyc','approved','offer_generated',
                'offer_accepted','offer_rejected','agreement_signed',
                'disbursed','active','closed','rejected'
            ])->default('draft');

            $table->json('workflow_history')->nullable(); // [{status, at, by}]
            $table->integer('risk_score')->nullable();
            $table->text('rejection_reason')->nullable();

            // Field verification
            $table->string('field_verifier')->nullable();
            $table->json('field_geo')->nullable(); // {lat, lng}
            $table->text('field_notes')->nullable();
            $table->timestamp('field_verified_at')->nullable();

            // Video KYC
            $table->string('video_kyc_path')->nullable();
            $table->string('selfie_path')->nullable();
            $table->timestamp('video_kyc_verified_at')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('disbursed_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('loan_applications'); }
};
