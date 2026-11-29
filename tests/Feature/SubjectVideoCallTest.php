<?php

namespace Tests\Feature;

use App\Models\SubjectVideoSession;
use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubjectVideoCallTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_subject_page_has_a_contextual_video_call_entry_point(): void
    {
        foreach ([
            'mechanics-3d' => 'Mekanika & Gerak',
            'molecular-geometry-3d' => 'Ikatan & Geometri Molekul',
            'electromagnetism-3d' => 'Listrik & Magnet',
        ] as $slug => $subjectName) {
            $response = $this->get(route('virtulab.lab', $slug));

            $response->assertOk();
            $response->assertSee('Video Call '.$subjectName);
            $response->assertSee('OFFLINE');
            $response->assertSee(route('login'));
        }
    }

    public function test_only_administrators_are_offered_the_tutor_role(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);

        $this->actingAs($administrator)
            ->get(route('virtulab.lab', 'mechanics-3d'))
            ->assertOk()
            ->assertSee('Tutor / Specialist')
            ->assertDontSee('Join the session, listen, ask questions, and participate.');

        $this->actingAs($student)
            ->get(route('virtulab.lab', 'mechanics-3d'))
            ->assertOk()
            ->assertSee('Student')
            ->assertDontSee('Tutor / Specialist')
            ->assertSee('Menunggu sesi tutor');
    }

    public function test_administrator_can_start_a_subject_session_and_student_joins_the_same_room(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);

        $startResponse = $this->actingAs($administrator)->post(
            route('subject-video-calls.join', 'mechanics-3d'),
            ['role' => 'tutor'],
        );
        $session = SubjectVideoSession::query()->sole();

        $startResponse->assertRedirect(route('subject-video-calls.prejoin', [
            'slug' => 'mechanics-3d',
            'session' => $session,
        ]));
        $this->assertModelExists($session);
        $this->assertSame('mechanics-3d', $session->subject_slug);
        $this->assertSame('active', $session->status);
        $this->assertSame('virtulabs-mechanics-3d-'.$session->getKey(), $session->roomName());

        $joinResponse = $this->actingAs($student)->post(
            route('subject-video-calls.join', 'mechanics-3d'),
            ['role' => 'student'],
        );

        $joinResponse->assertRedirect(route('subject-video-calls.prejoin', [
            'slug' => 'mechanics-3d',
            'session' => $session,
        ]));
        $this->assertDatabaseCount('subject_video_sessions', 1);
        $this->assertSame('virtulabs-mechanics-3d-'.$session->getKey(), $session->roomName());
    }

    public function test_subject_sessions_use_unique_rooms_and_reject_cross_subject_access(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $sessions = [];

        foreach (['mechanics-3d', 'molecular-geometry-3d', 'electromagnetism-3d'] as $slug) {
            $this->actingAs($administrator)->post(
                route('subject-video-calls.join', $slug),
                ['role' => 'tutor'],
            )->assertRedirect();

            $sessions[$slug] = SubjectVideoSession::query()
                ->where('subject_slug', $slug)
                ->sole();
        }

        $this->assertCount(3, array_unique(array_map(
            fn (SubjectVideoSession $session): string => $session->roomName(),
            $sessions,
        )));

        $this->actingAs($administrator)
            ->get(route('subject-video-calls.prejoin', [
                'slug' => 'molecular-geometry-3d',
                'session' => $sessions['mechanics-3d'],
            ]))
            ->assertNotFound();
    }

    public function test_request_with_a_role_not_authorized_for_the_account_is_rejected(): void
    {
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $this->actingAs($student)
            ->from(route('virtulab.lab', 'mechanics-3d'))
            ->post(route('subject-video-calls.join', 'mechanics-3d'), ['role' => 'tutor'])
            ->assertRedirect(route('virtulab.lab', 'mechanics-3d'))
            ->assertSessionHasErrors('role');

        $this->actingAs($administrator)
            ->from(route('virtulab.lab', 'molecular-geometry-3d'))
            ->post(route('subject-video-calls.join', 'molecular-geometry-3d'), ['role' => 'student'])
            ->assertRedirect(route('virtulab.lab', 'molecular-geometry-3d'))
            ->assertSessionHasErrors('role');

        $this->assertDatabaseCount('subject_video_sessions', 0);
    }

    public function test_student_cannot_join_a_subject_without_an_active_session(): void
    {
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);

        $this->actingAs($student)
            ->from(route('virtulab.lab', 'electromagnetism-3d'))
            ->post(route('subject-video-calls.join', 'electromagnetism-3d'), ['role' => 'student'])
            ->assertRedirect(route('virtulab.lab', 'electromagnetism-3d'))
            ->assertSessionHasErrors('session');

        $this->assertDatabaseCount('subject_video_sessions', 0);
    }

    public function test_only_the_session_starter_can_end_a_session_and_ended_rooms_cannot_be_joined(): void
    {
        $starter = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $otherAdministrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);

        $this->actingAs($starter)->post(
            route('subject-video-calls.join', 'electromagnetism-3d'),
            ['role' => 'tutor'],
        );
        $session = SubjectVideoSession::query()->sole();

        $this->actingAs($otherAdministrator)
            ->post(route('subject-video-calls.end', $session))
            ->assertForbidden();

        $this->actingAs($starter)
            ->post(route('subject-video-calls.end', $session))
            ->assertRedirect(route('virtulab.lab', 'electromagnetism-3d'));

        $session->refresh();
        $this->assertSame('ended', $session->status);
        $this->assertNull($session->active_subject_slug);
        $this->assertNotNull($session->ended_at);

        $this->actingAs($student)
            ->get(route('subject-video-calls.meeting', [
                'slug' => 'electromagnetism-3d',
                'session' => $session,
            ]))
            ->assertNotFound();
    }

    public function test_guests_are_redirected_from_subject_prejoin_and_meeting_pages(): void
    {
        $starter = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);

        $this->actingAs($starter)->post(
            route('subject-video-calls.join', 'molecular-geometry-3d'),
            ['role' => 'tutor'],
        );
        $session = SubjectVideoSession::query()->sole();
        auth()->logout();

        $this->get(route('subject-video-calls.prejoin', [
            'slug' => 'molecular-geometry-3d',
            'session' => $session,
        ]))->assertRedirect(route('login'));

        $this->get(route('subject-video-calls.meeting', [
            'slug' => 'molecular-geometry-3d',
            'session' => $session,
        ]))->assertRedirect(route('login'));
    }
}
