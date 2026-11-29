<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\UserAiToken;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserAiToken>
 */
class UserAiTokenFactory extends Factory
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
            'balance' => 0,
            'total_earned' => 0,
        ];
    }
}
