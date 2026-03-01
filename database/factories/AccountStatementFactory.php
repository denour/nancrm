<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AccountStatement>
 */
class AccountStatementFactory extends Factory
{
    public function definition(): array
    {
        $totalOrders = fake()->randomFloat(2, 500, 5000);
        $totalPayments = fake()->randomFloat(2, 200, $totalOrders);

        return [
            'client_id' => Client::factory(),
            'period_start' => now()->subMonth()->startOfMonth(),
            'period_end' => now()->subMonth()->endOfMonth(),
            'total_orders' => $totalOrders,
            'total_payments' => $totalPayments,
            'balance' => round($totalOrders - $totalPayments, 2),
            'pdf_path' => null,
            'generated_at' => now(),
        ];
    }
}
