<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Personal
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->date('dob')->nullable();
            $table->enum('gender', ['male','female','other'])->nullable();
            $table->enum('marital_status', ['single','married','divorced','widowed'])->nullable();

            // Contact
            $table->string('alternate_mobile', 15)->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('district')->nullable();
            $table->string('pincode', 10)->nullable();

            // KYC
            $table->string('aadhaar_number', 20)->nullable()->index();
            $table->string('pan_number', 15)->nullable()->index();
            $table->string('voter_id')->nullable();

            // Employment
            $table->enum('occupation_type', ['salaried','self_employed','business'])->nullable();
            $table->string('employer_name')->nullable();
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->integer('years_in_job')->nullable();
            $table->string('gst_number')->nullable();

            // Bank
            $table->string('bank_account_holder')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_ifsc')->nullable();
            $table->string('bank_name')->nullable();

            // Document paths
            $table->string('photo_path')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('aadhaar_front_path')->nullable();
            $table->string('aadhaar_back_path')->nullable();
            $table->string('pan_path')->nullable();
            $table->string('cancelled_cheque_path')->nullable();

            // Branch
            $table->string('branch_code')->default('SNL-HO');

            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('user_profiles'); }
};
