<?php

namespace Tests\Feature;

use App\Models\AiTokenTransaction;
use App\Models\ModuleAssessment;
use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModuleAssessmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_official_module_questions_but_students_cannot_manage_them(): void
    {
        $administrator = User::factory()->create(['role' => UserRole::Administrator]);
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($administrator)
            ->post(route('admin.assessments.store'), [
                'module_slug' => 'mechanics-3d',
                'type' => 'pretest',
                'question_text' => '<script>alert(1)</script>',
                'options' => [
                    'A' => 'Pilihan A',
                    'B' => 'Pilihan B',
                    'C' => 'Pilihan C',
                    'D' => 'Pilihan D',
                ],
                'correct_option' => 'B',
            ])
            ->assertRedirect(route('admin.assessments.index'));

        $this->assertDatabaseHas('module_assessments', [
            'module_slug' => 'mechanics-3d',
            'type' => 'pretest',
            'correct_option' => 'B',
        ]);

        $this->actingAs($administrator)
            ->get(route('admin.assessments.index'))
            ->assertOk()
            ->assertSee('<script>alert(1)</script>')
            ->assertDontSee('<script>alert(1)</script>', false);

        $this->actingAs($student)
            ->get(route('admin.assessments.index'))
            ->assertForbidden();
    }

    public function test_posttest_is_private_until_pretest_and_practice_are_complete(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $pretest = ModuleAssessment::factory()->create([
            'type' => 'pretest',
            'correct_option' => 'A',
        ]);
        ModuleAssessment::factory()->create([
            'type' => 'posttest',
            'correct_option' => 'C',
        ]);
        $this->actingAs($student)->get(route('virtulab.lab', 'mechanics-3d'))->assertOk();

        $this->get(route('virtulab.lab', 'mechanics-3d'))
            ->assertOk()
            ->assertSee('aria-disabled="true"', false);

        $this->post(route('student.virtulab.practice-sessions.complete', 'mechanics-3d'))
            ->assertConflict();

        $this->actingAs($student)
            ->getJson(route('student.module-assessments.show', ['slug' => 'mechanics-3d', 'type' => 'posttest']))
            ->assertConflict();

        $this->getJson(route('student.module-assessments.show', ['slug' => 'mechanics-3d', 'type' => 'pretest']))
            ->assertOk()
            ->assertJsonMissingPath('questions.0.correct_option')
            ->assertJsonPath('questions.0.question_text', $pretest->question_text);

        $this->postJson(route('student.module-assessments.submit', 'mechanics-3d'), [
            'type' => 'pretest',
            'answers' => [$pretest->getKey() => 'A'],
        ])->assertOk();

        $this->getJson(route('student.module-assessments.show', ['slug' => 'mechanics-3d', 'type' => 'posttest']))
            ->assertConflict();

        $this->post(route('student.virtulab.practice-sessions.complete', 'mechanics-3d'))
            ->assertRedirect(route('virtulab.lab', 'mechanics-3d'));

        $this->getJson(route('student.module-assessments.show', ['slug' => 'mechanics-3d', 'type' => 'posttest']))
            ->assertOk()
            ->assertJsonMissingPath('questions.0.correct_option');
    }

    public function test_perfect_pretest_and_posttest_award_one_global_token_once(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $pretest = ModuleAssessment::factory()->create([
            'type' => 'pretest',
            'correct_option' => 'B',
        ]);
        $posttest = ModuleAssessment::factory()->create([
            'type' => 'posttest',
            'correct_option' => 'D',
        ]);
        $this->actingAs($student)->get(route('virtulab.lab', 'mechanics-3d'))->assertOk();

        $this->postJson(route('student.module-assessments.submit', 'mechanics-3d'), [
            'type' => 'pretest',
            'answers' => [$pretest->getKey() => 'B'],
            'score' => 0,
        ])->assertOk()
            ->assertJsonPath('score', 100)
            ->assertJsonPath('reward_earned', false);

        $this->post(route('student.virtulab.practice-sessions.complete', 'mechanics-3d'))
            ->assertRedirect(route('virtulab.lab', 'mechanics-3d'));

        $this->postJson(route('student.module-assessments.submit', 'mechanics-3d'), [
            'type' => 'posttest',
            'answers' => [$posttest->getKey() => 'D'],
        ])->assertOk()
            ->assertJsonPath('score', 100)
            ->assertJsonPath('reward_earned', true)
            ->assertJsonPath('progress.token_balance', 1);

        $this->postJson(route('student.module-assessments.submit', 'mechanics-3d'), [
            'type' => 'posttest',
            'answers' => [$posttest->getKey() => 'D'],
        ])->assertOk()
            ->assertJsonPath('reward_earned', false)
            ->assertJsonPath('progress.token_balance', 1);

        $this->assertDatabaseHas('student_assessment_attempts', [
            'user_id' => $student->getKey(),
            'module_slug' => 'mechanics-3d',
            'pretest_score' => 100,
            'posttest_score' => 100,
            'is_reward_claimed' => true,
        ]);
        $this->assertDatabaseHas('user_ai_tokens', [
            'user_id' => $student->getKey(),
            'balance' => 1,
            'total_earned' => 1,
        ]);
        $this->assertSame(
            1,
            AiTokenTransaction::query()
                ->whereBelongsTo($student)
                ->where('type', 'earn_perfect_test')
                ->count(),
        );
    }

    public function test_student_can_continue_simulation_before_official_questions_are_added(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);

        $this->actingAs($student)
            ->get(route('virtulab.lab', 'mechanics-3d'))
            ->assertOk()
            ->assertSee('Soal resmi belum ditambahkan administrator.')
            ->assertSee('aria-disabled="false"', false);
    }
}
