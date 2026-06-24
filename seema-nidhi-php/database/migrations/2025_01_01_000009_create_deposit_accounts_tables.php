<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fd_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('fd_no')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('deposit_amount', 14, 2);
            $table->integer('tenure_months');
            $table->decimal('interest_rate', 5, 2);
            $table->decimal('maturity_amount', 14, 2);
            $table->date('start_date');
            $table->date('maturity_date');
            $table->enum('status', ['pending','active','matured','closed','premature_closed'])->default('pending');
            $table->string('nominee_name')->nullable();
            $table->string('nominee_relation')->nullable();
            $table->timestamps();
        });

        Schema::create('rd_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('rd_no')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('monthly_installment', 12, 2);
            $table->integer('tenure_months');
            $table->decimal('interest_rate', 5, 2);
            $table->decimal('maturity_amount', 14, 2);
            $table->date('start_date');
            $table->date('maturity_date');
            $table->integer('installments_paid')->default(0);
            $table->enum('status', ['pending','active','matured','closed'])->default('pending');
            $table->timestamps();
        });

        Schema::create('rd_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rd_account_id')->constrained()->cascadeOnDelete();
            $table->integer('installment_no');
            $table->date('due_date');
            $table->decimal('amount', 12, 2);
            $table->date('paid_at')->nullable();
            $table->enum('status', ['pending','paid','overdue'])->default('pending');
            $table->timestamps();
        });

        Schema::create('savings_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_no')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('balance', 14, 2)->default(0);
            $table->decimal('interest_rate', 5, 2)->default(3.5);
            $table->enum('status', ['active','blocked','closed'])->default('active');
            $table->date('opened_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_accounts');
        Schema::dropIfExists('rd_installments');
        Schema::dropIfExists('rd_accounts');
        Schema::dropIfExists('fd_accounts');
    }
};
