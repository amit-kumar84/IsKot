<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id')->unique()->nullable();   // SNL-2025-000001
            $table->string('mobile_number', 15)->unique();
            $table->string('email')->unique()->nullable();
            $table->string('password')->nullable();                 // For admins/staff
            $table->string('mpin_hash')->nullable();                // For customers
            $table->string('name')->nullable();
            $table->enum('role', ['customer','admin','manager','officer','auditor','recovery'])->default('customer');
            $table->enum('status',['active','pending','blocked'])->default('pending');
            $table->string('device_id')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->integer('failed_login_attempts')->default(0);
            $table->integer('profile_completion')->default(0);
            $table->integer('credit_score')->default(0);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
