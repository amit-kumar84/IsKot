<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('loan_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->cascadeOnDelete();
            $table->string('doc_type'); // aadhaar_front, pan, salary_slip, etc.
            $table->string('file_path');
            $table->enum('status', ['pending','verified','rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('loan_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('relationship');
            $table->string('mobile_number', 15);
            $table->text('address')->nullable();
            $table->string('id_proof_path')->nullable();
            $table->timestamps();
        });

        Schema::create('loan_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->cascadeOnDelete();
            $table->decimal('approved_amount', 14, 2);
            $table->decimal('interest_rate', 5, 2);
            $table->integer('tenure_months');
            $table->decimal('emi_amount', 12, 2);
            $table->decimal('processing_fee', 10, 2)->default(0);
            $table->decimal('documentation_fee', 10, 2)->default(0);
            $table->decimal('insurance_fee', 10, 2)->default(0);
            $table->decimal('disbursement_amount', 14, 2);
            $table->decimal('total_interest', 14, 2);
            $table->decimal('total_payable', 14, 2);
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('late_fee_per_day', 8, 2)->default(50);
            $table->enum('status', ['pending','accepted','rejected','expired'])->default('pending');
            $table->timestamp('offered_at')->nullable();
            $table->timestamp('responded_at')->nullable();
            $table->timestamps();
        });

        Schema::create('loan_agreements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->cascadeOnDelete();
            $table->string('agreement_no')->unique();
            $table->string('pdf_path')->nullable();
            $table->boolean('digitally_signed')->default(false);
            $table->timestamp('signed_at')->nullable();
            $table->string('signature_ip', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_agreements');
        Schema::dropIfExists('loan_offers');
        Schema::dropIfExists('loan_references');
        Schema::dropIfExists('loan_documents');
    }
};
