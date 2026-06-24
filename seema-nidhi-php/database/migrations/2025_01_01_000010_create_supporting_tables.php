<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('txn_no')->unique();
            $table->foreignId('user_id')->constrained();
            $table->enum('type', ['credit','debit']);
            $table->enum('category', ['emi','fd_deposit','fd_maturity','rd_installment','rd_maturity','savings_deposit','savings_withdraw','disbursement','fee','penalty','interest','adjustment']);
            $table->decimal('amount', 14, 2);
            $table->string('reference_type')->nullable();   // App\Models\LoanApplication
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->text('description')->nullable();
            $table->string('mode')->default('online');
            $table->enum('status', ['success','pending','failed'])->default('success');
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('channel'); // sms, whatsapp, email, push, inapp
            $table->string('title');
            $table->text('body');
            $table->string('event')->nullable(); // OTP, LOAN_APPROVED, EMI_DUE, ...
            $table->boolean('is_read')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action');
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('login_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_id')->nullable();
            $table->enum('result', ['success','failed']);
            $table->timestamp('logged_in_at');
            $table->timestamps();
        });

        Schema::create('support_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_no')->unique();
            $table->foreignId('user_id')->constrained();
            $table->string('subject');
            $table->text('message');
            $table->enum('priority', ['low','medium','high','urgent'])->default('medium');
            $table->enum('status', ['open','in_progress','resolved','closed'])->default('open');
            $table->foreignId('assigned_to')->nullable()->constrained('users');
            $table->timestamps();
        });

        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('city');
            $table->string('state');
            $table->string('manager_name')->nullable();
            $table->string('contact')->nullable();
            $table->timestamps();
        });

        Schema::create('accounting_entries', function (Blueprint $table) {
            $table->id();
            $table->date('entry_date');
            $table->string('voucher_no');
            $table->string('account_head');   // cash, bank, interest_income, etc.
            $table->enum('type', ['debit','credit']);
            $table->decimal('amount', 14, 2);
            $table->text('narration')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accounting_entries');
        Schema::dropIfExists('branches');
        Schema::dropIfExists('support_tickets');
        Schema::dropIfExists('login_history');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('transactions');
    }
};
