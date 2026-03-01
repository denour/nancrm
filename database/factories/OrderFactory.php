<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $cost = fake()->randomFloat(2, 50, 500);
        $total = $cost * fake()->randomFloat(2, 1.2, 2.0);

        return [
            'client_id' => Client::factory(),
            'description' => fake()->sentence(),
            'items' => [
                ['name' => fake()->word(), 'quantity' => fake()->numberBetween(1, 5), 'price' => fake()->randomFloat(2, 10, 200)],
            ],
            'total' => round($total, 2),
            'cost' => round($cost, 2),
            'profit' => round($total - $cost, 2),
            'status' => OrderStatus::Pending,
            'order_date' => fake()->dateTimeBetween('-3 months', 'now'),
            'delivery_date' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }

    public function purchased(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Purchased,
        ]);
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Delivered,
            'delivery_date' => fake()->dateTimeBetween('-1 month', 'now'),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OrderStatus::Cancelled,
        ]);
    }
}
