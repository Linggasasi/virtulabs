<?php

namespace Database\Factories;

use App\Models\StudentAssessmentAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudentAssessmentAttempt>
 */
class StudentAssessmentAttemptFactory extends Factory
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
            'module_slug' => 'mechanics-3d',
            'pretest_score' => null,
            'posttest_score' => null,
            'is_reward_claimed' => false,
        ];
    }
}
