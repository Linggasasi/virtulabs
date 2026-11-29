<?php

namespace Tests\Feature;

use App\Enums\JitsiCallStatus;
use App\Models\JitsiCall;
use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminJitsiCallTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_is_forbidden_from_admin_jitsi_endpoints(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);
        $call = JitsiCall::query()->create([
            'call_id' => '11111111-1111-1111-1111-111111111111',
            'room_name' => 'virtulabs-call-test01',
            'student_id' => $student->id,
            'caller_name' => $student->name,
            'topic' => 'Gerak Parabola',
            'status' => JitsiCallStatus::Ringing,
        ]);

        $this->actingAs($student)->get(route('admin.jitsi.index'))->assertForbidden();
        $this->actingAs($student)->getJson(route('admin.jitsi.pending'))->assertForbidden();
        $this->actingAs($student)->postJson(route('admin.jitsi.accept', $call))->assertForbidden();
    }

    public function test_student_can_start_and_cancel_jitsi_call(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student]);

        $createResponse = $this->actingAs($student)->postJson(route('jitsi-calls.store'), [
            'topic' => 'Titrasi Asam Basa',
            'notes' => 'Bingung menentukan titik ekuivalen',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('call.status', 'ringing');

        $callId = $createResponse->json('call.id');

        $this->actingAs($student)
            ->postJson(route('jitsi-calls.cancel', $callId))
            ->assertOk()
            ->assertJsonPath('status', 'cancelled');
    }

    public function test_admin_can_accept_and_reject_ringing_calls_but_cannot_reaccept_handled_call(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Administrator]);
        $student = User::factory()->create(['role' => UserRole::Student]);

        $callOne = JitsiCall::query()->create([
            'call_id' => '22222222-2222-2222-2222-222222222222',
            'room_name' => 'virtulabs-call-test02',
            'student_id' => $student->id,
            'caller_name' => $student->name,
            'topic' => 'Hukum Ohm',
            'status' => JitsiCallStatus::Ringing,
        ]);

        $callTwo = JitsiCall::query()->create([
            'call_id' => '33333333-3333-3333-3333-333333333333',
            'room_name' => 'virtulabs-call-test03',
            'student_id' => $student->id,
            'caller_name' => $student->name,
            'topic' => 'Osmosis Sel',
            'status' => JitsiCallStatus::Ringing,
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.jitsi.pending'))
            ->assertOk()
            ->assertJsonPath('count', 2);

        $this->actingAs($admin)
            ->postJson(route('admin.jitsi.accept', $callOne))
            ->assertOk()
            ->assertJsonPath('status', 'accepted')
            ->assertJsonPath('room_name', 'virtulabs-call-test02');

        $this->actingAs($admin)
            ->postJson(route('admin.jitsi.reject', $callTwo), ['reject_reason' => 'Sedang rapat'])
            ->assertOk()
            ->assertJsonPath('status', 'rejected');

        $this->actingAs($admin)
            ->postJson(route('admin.jitsi.accept', $callTwo))
            ->assertStatus(409);
    }
}
