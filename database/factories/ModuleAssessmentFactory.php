<?php

namespace Database\Factories;

use App\Models\ModuleAssessment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ModuleAssessment>
 */
class ModuleAssessmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'module_slug' => 'mechanics-3d',
            'type' => 'pretest',
            'question_text' => 'Question used only in automated tests?',
            'options' => [
                'A' => 'Test option A',
                'B' => 'Test option B',
                'C' => 'Test option C',
                'D' => 'Test option D',
            ],
            'correct_option' => 'A',
        ];
    }
}
