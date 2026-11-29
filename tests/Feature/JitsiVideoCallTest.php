<?php

namespace Tests\Feature;

use App\Models\Laboratory;
use App\Models\SubjectVideoSession;
use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JitsiVideoCallTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_general_and_laboratory_video_calls(): void
    {
        $laboratory = Laboratory::factory()->create([
            'slug' => 'fisika',
        ]);

        $this->get(route('video-call.general'))
            ->assertRedirect(route('login'));
        $this->get(route('laboratories.video-call', $laboratory->slug))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_open_the_general_video_call(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('video-call.general'));

        $response->assertOk();
        $response->assertViewHas('roomName', 'virtulabs-general');
        $response->assertSee('Video Call Regular');
        $response->assertSee(route('video-call.general'));
    }

    public function test_laboratory_video_call_uses_a_separate_room_and_is_linked_from_the_laboratory(): void
    {
        $user = User::factory()->create();
        $laboratory = Laboratory::factory()->create([
            'name' => 'Laboratorium Fisika',
            'slug' => 'fisika',
        ]);

        $this->actingAs($user)
            ->get(route('laboratories.show', $laboratory->slug))
            ->assertOk()
            ->assertSee(route('laboratories.video-call', $laboratory->slug));

        $response = $this->actingAs($user)
            ->get(route('laboratories.video-call', $laboratory->slug));

        $response->assertOk();
        $response->assertViewHas('laboratory', $laboratory);
        $response->assertViewHas('roomName', 'virtulabs-lab-fisika');
        $response->assertSee('Video Call · Laboratorium Fisika');
    }

    public function test_jaas_jwt_is_signed_room_scoped_and_keeps_the_private_key_server_side(): void
    {
        $user = User::factory()->create();
        $keyPair = $this->createKeyPair();
        config([
            'services.jitsi.domain' => '8x8.vc',
            'services.jitsi.jwt_enabled' => true,
            'services.jitsi.app_id' => 'vpaas-magic-cookie-test-app',
            'services.jitsi.key_id' => 'test-key-id',
            'services.jitsi.private_key' => $keyPair['private'],
            'services.jitsi.private_key_path' => null,
        ]);

        $response = $this->actingAs($user)->get(route('video-call.general'));

        $response->assertOk();
        $response->assertSee('vpaas-magic-cookie-test-app/virtulabs-general');
        $response->assertViewHas('jwt');
        $jwt = $response['jwt'];
        $this->assertIsString($jwt);
        $segments = explode('.', $jwt);
        $this->assertCount(3, $segments);

        $header = $this->decodeJwtPart($segments[0]);
        $payload = $this->decodeJwtPart($segments[1]);
        $signature = $this->decodeBase64Url($segments[2]);

        $this->assertSame('RS256', $header['alg']);
        $this->assertSame('vpaas-magic-cookie-test-app/test-key-id', $header['kid']);
        $this->assertSame('jitsi', $payload['aud']);
        $this->assertSame('vpaas-magic-cookie-test-app/virtulabs-general', $payload['room']);
        $this->assertSame('vpaas-magic-cookie-test-app', $payload['sub']);
        $this->assertSame((string) $user->id, $payload['context']['user']['id']);
        $this->assertSame('false', $payload['context']['user']['moderator']);
        $this->assertSame(
            1,
            openssl_verify(
                $segments[0].'.'.$segments[1],
                $signature,
                $keyPair['public'],
                OPENSSL_ALGO_SHA256,
            ),
        );
        $response->assertDontSee($keyPair['private']);
    }

    public function test_subject_meeting_jwt_scopes_the_room_and_moderator_claim_to_verified_account_role(): void
    {
        $administrator = User::factory()->create([
            'role' => UserRole::Administrator,
        ]);
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);
        $session = SubjectVideoSession::query()->create([
            'subject_slug' => 'molecular-geometry-3d',
            'active_subject_slug' => 'molecular-geometry-3d',
            'started_by' => $administrator->getKey(),
            'status' => 'active',
        ]);
        $keyPair = $this->createKeyPair();
        config([
            'services.jitsi.domain' => '8x8.vc',
            'services.jitsi.jwt_enabled' => true,
            'services.jitsi.app_id' => 'test-app',
            'services.jitsi.key_id' => 'test-key-id',
            'services.jitsi.private_key' => $keyPair['private'],
            'services.jitsi.private_key_path' => null,
        ]);

        $tutorResponse = $this->actingAs($administrator)->get(route('subject-video-calls.meeting', [
            'slug' => 'molecular-geometry-3d',
            'session' => $session,
        ]));
        $studentResponse = $this->actingAs($student)->get(route('subject-video-calls.meeting', [
            'slug' => 'molecular-geometry-3d',
            'session' => $session,
        ]));

        $tutorResponse->assertOk();
        $studentResponse->assertOk();
        $tutorResponse->assertDontSee($keyPair['private']);
        $studentResponse->assertDontSee($keyPair['private']);
        $this->assertSame('Tutor / Specialist', $tutorResponse['roleLabel']);
        $this->assertSame('Student', $studentResponse['roleLabel']);

        $tutorClaims = $this->decodeJwtPart(explode('.', $tutorResponse['jwt'])[1]);
        $studentClaims = $this->decodeJwtPart(explode('.', $studentResponse['jwt'])[1]);
        $roomName = 'vpaas-magic-cookie-test-app/'.$session->roomName();

        $this->assertSame($roomName, $tutorClaims['room']);
        $this->assertSame($roomName, $studentClaims['room']);
        $this->assertSame('true', $tutorClaims['context']['user']['moderator']);
        $this->assertSame('false', $studentClaims['context']['user']['moderator']);
    }

    /**
     * @return array{private: string, public: string}
     */
    private function createKeyPair(): array
    {
        $configPath = tempnam(sys_get_temp_dir(), 'virtulabs-openssl-');
        $this->assertNotFalse($configPath);

        try {
            $configWritten = file_put_contents(
                $configPath,
                "openssl_conf = openssl_init\n[openssl_init]\nproviders = provider_sect\n[provider_sect]\ndefault = default_sect\n[default_sect]\nactivate = 1\n",
            );
            $this->assertNotFalse($configWritten);

            $key = openssl_pkey_new([
                'config' => $configPath,
                'private_key_bits' => 2048,
                'private_key_type' => OPENSSL_KEYTYPE_RSA,
            ]);

            $this->assertNotFalse($key);
            $privateKey = '';
            $this->assertTrue(openssl_pkey_export($key, $privateKey, null, ['config' => $configPath]));
            $details = openssl_pkey_get_details($key);
            $this->assertIsArray($details);
        } finally {
            if (is_file($configPath)) {
                unlink($configPath);
            }
        }

        return [
            'private' => $privateKey,
            'public' => $details['key'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJwtPart(string $part): array
    {
        return json_decode($this->decodeBase64Url($part), true, flags: JSON_THROW_ON_ERROR);
    }

    private function decodeBase64Url(string $value): string
    {
        $padded = strtr($value, '-_', '+/').str_repeat('=', (4 - strlen($value) % 4) % 4);
        $decoded = base64_decode($padded, true);
        $this->assertNotFalse($decoded);

        return $decoded;
    }
}
