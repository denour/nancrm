<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AiConversation>
 */
class AiConversationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'messages' => [
                ['role' => 'user', 'content' => fake()->sentence()],
                ['role' => 'assistant', 'content' => fake()->paragraph()],
            ],
            'model' => 'gpt-4o-mini',
            'tokens_used' => fake()->numberBetween(100, 5000),
        ];
    }
}
