<?php
/**
 * MicroLend SaaS - Loan Calculator Service
 * Logic for calculating loan repayments.
 */

namespace App\Services;

class CalculatorService {
    /**
     * Calculate monthly loan repayment.
     * 
     * @param float $amount Principal amount
     * @param float $interestRate Monthly interest rate (e.g. 0.02 for 2%)
     * @param int $term Term in months
     * @return array Breakdown of the calculation
     */
    public function calculate(float $amount, float $interestRate, int $term): array {
        // Simple Interest Calculation
        // Total Interest = Principal * (Rate * Term)
        $totalInterest = $amount * ($interestRate * $term);
        $totalRepayable = $amount + $totalInterest;
        $monthlyRepayment = $totalRepayable / $term;

        return [
            'principal' => round($amount, 2),
            'monthly_rate' => $interestRate,
            'annual_rate_apr' => round(($interestRate * 12) * 100, 2),
            'term_months' => $term,
            'monthly_repayment' => round($monthlyRepayment, 2),
            'total_interest' => round($totalInterest, 2),
            'total_repayable' => round($totalRepayable, 2),
            'currency' => 'PHP',
            'status' => 'success'
        ];
    }

    /**
     * Amortized Repayment (Optional - for advanced institutions)
     * P = [ r*A ] / [ 1 - (1+r)^-n ]
     */
}
