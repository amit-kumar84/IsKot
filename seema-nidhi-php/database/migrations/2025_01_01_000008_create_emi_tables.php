<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('emi_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_application_id')->constrained()->cascadeOnDelete();
            $table->integer('installment_no');
            $table->date('due_date');
            $table->decimal('principal_amount', 12, 2);
            $table->decimal('interest_amount', 12, 2);
            $table->decimal('penalty_amount', 12, 2)->default(0);
            $table->decimal('total_due', 12, 2);
            $table->decimal('paid_amount', 12, 2)->default(0);
            $table->date('paid_at')->nullable();
            $table->enum('status', ['pending','paid','overdue','partial'])->default('pending');
            $table->timestamps();
        });

        Schema::create('emi_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('emi_schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained();
            $table->decimal('amount', 12, 2);
            $table->string('payment_mode')->default('online'); // online, cash, cheque, upi
            $table->string('reference_no')->nullable();
            $table->string('gateway')->nullable();    // razorpay, manual
            $table->enum('status', ['success','pending','failed'])->default('success');
            $table->timestamp('paid_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emi_payments');
        Schema::dropIfExists('emi_schedules');
    }
};
