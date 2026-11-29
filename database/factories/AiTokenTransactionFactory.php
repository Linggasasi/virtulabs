<?php

namespace Database\Factories;

use App\Models\AiTokenTransaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AiTokenTransaction>
 */
class AiTokenTransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => 'spend_ai_question',
            'amount' => -1,
            'reference_id' => (string) fake()->unique()->numerify('attempt-#####'),
            'description' => 'AI practice question',
        ];
    }
}
