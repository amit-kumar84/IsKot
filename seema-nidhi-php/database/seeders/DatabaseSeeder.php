<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\FdAccount;
use App\Models\SavingsAccount;
use App\Models\User;
use App\Models\UserProfile;
use App\Services\DepositCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /* ---------- Admin ---------- */
        $admin = User::create([
            'customer_id'   => 'SNL-ADM-0001',
            'name'          => 'Super Admin',
            'mobile_number' => '9000000001',
            'email'         => 'admin@seemanidhi.com',
            'password'      => Hash::make('Admin@123'),
            'role'          => 'admin',
            'status'        => 'active',
        ]);

        User::create([
            'customer_id'   => 'SNL-OFC-0001',
            'name'          => 'Demo Loan Officer',
            'mobile_number' => '9000000002',
            'email'         => 'officer@seemanidhi.com',
            'password'      => Hash::make('Officer@123'),
            'role'          => 'officer',
            'status'        => 'active',
        ]);

        User::create([
            'customer_id'   => 'SNL-AUD-0001',
            'name'          => 'Demo Auditor',
            'mobile_number' => '9000000003',
            'email'         => 'auditor@seemanidhi.com',
            'password'      => Hash::make('Auditor@123'),
            'role'          => 'auditor',
            'status'        => 'active',
        ]);

        /* ---------- Branches ---------- */
        Branch::insert([
            ['code' => 'SNL-HO',   'name' => 'Head Office',  'city' => 'Bijnor',    'state' => 'Uttar Pradesh', 'manager_name' => 'HO Manager', 'contact' => '0000000000', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'SNL-MZN', 'name' => 'Muzaffarnagar', 'city' => 'Muzaffarnagar', 'state' => 'Uttar Pradesh', 'manager_name' => 'Branch Mgr', 'contact' => '0000000000', 'created_at' => now(), 'updated_at' => now()],
        ]);

        /* ---------- Demo customer ---------- */
        $customer = User::create([
            'customer_id'   => 'SNL-2025-000001',
            'name'          => 'Demo Customer',
            'mobile_number' => '9999999999',
            'email'         => 'demo@example.com',
            'mpin_hash'     => Hash::make('1234'),
            'role'          => 'customer',
            'status'        => 'active',
            'credit_score'  => 760,
            'profile_completion' => 85,
        ]);

        UserProfile::create([
            'user_id'         => $customer->id,
            'first_name'      => 'Demo',
            'last_name'       => 'Customer',
            'father_name'     => 'Ram Singh',
            'dob'             => '1995-03-15',
            'gender'          => 'male',
            'marital_status'  => 'single',
            'address'         => '123 MG Road',
            'city'            => 'Bijnor',
            'state'           => 'Uttar Pradesh',
            'district'        => 'Bijnor',
            'pincode'         => '246701',
            'aadhaar_number'  => '123412341234',
            'pan_number'      => 'ABCDE1234F',
            'occupation_type' => 'salaried',
            'employer_name'   => 'Tata Consultancy Services',
            'monthly_income'  => 65000,
            'years_in_job'    => 4,
            'bank_account_holder' => 'Demo Customer',
            'bank_account_number' => '123456789012',
            'bank_ifsc'           => 'HDFC0001234',
            'bank_name'           => 'HDFC Bank',
        ]);

        /* ---------- Demo FD & Savings ---------- */
        FdAccount::create([
            'fd_no'           => 'SNL-FD-2025-000001',
            'user_id'         => $customer->id,
            'deposit_amount'  => 50000,
            'tenure_months'   => 24,
            'interest_rate'   => 7.5,
            'maturity_amount' => DepositCalculator::fdMaturity(50000, 7.5, 24),
            'start_date'      => now()->subMonths(2),
            'maturity_date'   => now()->addMonths(22),
            'status'          => 'active',
            'nominee_name'    => 'Rohit Singh',
            'nominee_relation'=> 'Brother',
        ]);

        SavingsAccount::create([
            'account_no' => 'SNL-SA-2025-000001',
            'user_id'    => $customer->id,
            'balance'    => 12500,
            'opened_at'  => now()->subMonths(3),
        ]);
    }
}
