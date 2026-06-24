<?php

namespace App\Services;

use App\Models\LoanApplication;
use App\Models\User;

class CreditScoreEngine
{
    /**
     * Simple internal credit score (300-900).
     * Real implementation would integrate CIBIL/Experian.
     */
    public static function compute(User $user, LoanApplication $loan): int
    {
        $score = 600;

        $profile = $user->profile;
        if ($profile) {
            if ($profile->monthly_income >= 75000) $score += 80;
            elseif ($profile->monthly_income >= 30000) $score += 40;
            elseif ($profile->monthly_income >= 15000) $score += 20;

            if ($profile->occupation_type === 'salaried') $score += 30;
            if ($profile->years_in_job >= 3) $score += 20;
        }

        // Loan-to-income ratio
        $monthlyIncome = (float) ($profile->monthly_income ?? 0);
        if ($monthlyIncome > 0) {
            $emi = EmiCalculator::calculateEmi($loan->requested_amount, 14, $loan->tenure_months);
            $ratio = $emi / $monthlyIncome;
            if ($ratio < 0.3) $score += 50;
            elseif ($ratio < 0.5) $score += 20;
            else $score -= 50;
        }

        // Existing overdue penalty
        $overdueCount = $user->loans()->whereHas('emiSchedule', fn($q) => $q->where('status', 'overdue'))->count();
        $score -= $overdueCount * 30;

        return max(300, min(900, $score));
    }

    public static function riskLabel(int $score): string
    {
        return match (true) {
            $score >= 800 => 'Excellent',
            $score >= 700 => 'Good',
            $score >= 600 => 'Fair',
            $score >= 500 => 'Risky',
            default       => 'High Risk',
        };
    }
}
