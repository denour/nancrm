<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MessageTemplate>
 */
class MessageTemplateFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'type' => fake()->randomElement(['whatsapp', 'email']),
            'subject' => fake()->optional()->sentence(),
            'body' => 'Hola [cliente], tu saldo pendiente es [saldo]. Fecha: [fecha].',
            'is_active' => true,
        ];
    }

    public function whatsapp(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'whatsapp',
        ]);
    }

    public function email(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'email',
            'subject' => 'Estado de cuenta - [cliente]',
        ]);
    }
}
