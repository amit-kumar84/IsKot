<?php

namespace App\Services;

use App\Models\EmiSchedule;
use App\Models\LoanApplication;
use App\Models\LoanOffer;
use Illuminate\Support\Carbon;

class EmiCalculator
{
    /**
     * Calculate flat EMI using reducing-balance formula.
     *  EMI = P * r * (1+r)^n / ((1+r)^n - 1)
     */
    public static function calculateEmi(float $principal, float $annualRate, int $months): float
    {
        if ($months <= 0) return 0;
        $r = ($annualRate / 12) / 100;
        if ($r === 0.0) return round($principal / $months, 2);
        $numerator   = $principal * $r * pow(1 + $r, $months);
        $denominator = pow(1 + $r, $months) - 1;
        return round($numerator / $denominator, 2);
    }

    public static function summary(float $principal, float $rate, int $months, float $processingFee = 0, float $docFee = 0, float $insurance = 0): array
    {
        $emi          = self::calculateEmi($principal, $rate, $months);
        $totalPayable = round($emi * $months, 2);
        $totalInterest= round($totalPayable - $principal, 2);
        $disbursement = round($principal - $processingFee - $docFee - $insurance, 2);

        return [
            'emi'                  => $emi,
            'processing_fee'       => $processingFee,
            'documentation_fee'    => $docFee,
            'insurance_fee'        => $insurance,
            'disbursement_amount'  => $disbursement,
            'total_interest'       => $totalInterest,
            'total_payable'        => $totalPayable,
        ];
    }

    /**
     * Generate full EMI schedule on offer acceptance.
     */
    public static function generateSchedule(LoanApplication $loan, LoanOffer $offer): void
    {
        $loan->emiSchedule()->delete();

        $principal = (float) $offer->approved_amount;
        $rate      = (float) $offer->interest_rate;
        $months    = (int)   $offer->tenure_months;
        $monthlyRate = ($rate / 12) / 100;
        $emi       = self::calculateEmi($principal, $rate, $months);

        $balance   = $principal;
        $startDate = Carbon::parse($offer->start_date);

        for ($i = 1; $i <= $months; $i++) {
            $interest  = round($balance * $monthlyRate, 2);
            $principalPart = round($emi - $interest, 2);
            $balance   = max(0, round($balance - $principalPart, 2));

            EmiSchedule::create([
                'loan_application_id' => $loan->id,
                'installment_no'      => $i,
                'due_date'            => $startDate->copy()->addMonths($i),
                'principal_amount'    => $principalPart,
                'interest_amount'     => $interest,
                'total_due'           => $emi,
                'status'              => 'pending',
            ]);
        }
    }

    public static function penaltyFor(EmiSchedule $emi, float $perDay = 50): float
    {
        if ($emi->status === 'paid') return 0;
        $daysLate = max(0, now()->diffInDays($emi->due_date, false) * -1);
        return round($daysLate * $perDay, 2);
    }
}
