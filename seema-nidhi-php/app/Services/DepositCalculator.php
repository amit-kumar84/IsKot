<?php

namespace App\Services;

class DepositCalculator
{
    /**
     * FD maturity using compound interest (compounded quarterly).
     *  A = P (1 + r/n)^(n*t)
     */
    public static function fdMaturity(float $principal, float $annualRate, int $months): float
    {
        $t = $months / 12;
        $n = 4; // quarterly
        $r = $annualRate / 100;
        return round($principal * pow(1 + $r / $n, $n * $t), 2);
    }

    /**
     * RD maturity (monthly compounding approximation):
     *  M = R * [((1 + i)^n - 1) / (1 - (1 + i)^(-1/3))]
     * Simpler formula used: sum of compounded monthly deposits.
     */
    public static function rdMaturity(float $monthly, float $annualRate, int $months): float
    {
        $r = ($annualRate / 12) / 100;
        $sum = 0;
        for ($k = 1; $k <= $months; $k++) {
            $sum += $monthly * pow(1 + $r, $months - $k + 1);
        }
        return round($sum, 2);
    }
}
