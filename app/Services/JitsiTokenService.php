<?php

namespace App\Services;

use App\Models\User;
use App\UserRole;
use LogicException;
use RuntimeException;

class JitsiTokenService
{
    public function roomName(string $roomName): string
    {
        $appId = $this->appId();

        if (config('services.jitsi.domain') !== '8x8.vc' || $appId === '') {
            return $roomName;
        }

        return $appId.'/'.$roomName;
    }

    public function createToken(User $user, string $roomName, ?bool $moderator = null): ?string
    {
        if (! config('services.jitsi.jwt_enabled')) {
            return null;
        }

        $appId = $this->appId();
        $keyId = (string) config('services.jitsi.key_id');

        if ($appId === '' || $keyId === '') {
            throw new LogicException('Jitsi JWT is enabled, but the app ID or key ID is missing.');
        }

        $privateKey = $this->privateKey();
        $signingKey = openssl_pkey_get_private($privateKey);

        if ($signingKey === false) {
            throw new RuntimeException('The configured Jitsi private key is invalid.');
        }

        $issuedAt = now()->timestamp;
        $isModerator = $moderator ?? ($user->role === UserRole::Administrator);
        $header = [
            'alg' => 'RS256',
            'kid' => $appId.'/'.$keyId,
            'typ' => 'JWT',
        ];
        $payload = [
            'aud' => 'jitsi',
            'context' => [
                'user' => [
                    'id' => (string) $user->getAuthIdentifier(),
                    'name' => $user->name,
                    'moderator' => $isModerator ? 'true' : 'false',
                ],
                'features' => [
                    'livestreaming' => false,
                    'recording' => false,
                    'transcription' => false,
                    'outbound-call' => false,
                ],
                'room' => [
                    'regex' => false,
                ],
            ],
            'exp' => $issuedAt + (int) config('services.jitsi.token_ttl_seconds', 3600),
            'iss' => 'chat',
            'nbf' => $issuedAt - 5,
            'room' => $roomName,
            'sub' => $appId,
        ];

        $signingInput = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR))
            .'.'.$this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));

        if (! openssl_sign($signingInput, $signature, $signingKey, OPENSSL_ALGO_SHA256)) {
            throw new RuntimeException('Unable to sign the Jitsi JWT.');
        }

        return $signingInput.'.'.$this->base64UrlEncode($signature);
    }

    private function privateKey(): string
    {
        $privateKeyPath = config('services.jitsi.private_key_path');

        if (is_string($privateKeyPath) && $privateKeyPath !== '') {
            if (! is_readable($privateKeyPath)) {
                throw new RuntimeException('The configured Jitsi private key file is not readable.');
            }

            $privateKey = file_get_contents($privateKeyPath);

            if ($privateKey === false) {
                throw new RuntimeException('Unable to read the configured Jitsi private key file.');
            }

            return $privateKey;
        }

        $privateKey = config('services.jitsi.private_key');

        if (! is_string($privateKey) || $privateKey === '') {
            throw new LogicException('Jitsi JWT is enabled, but no private key is configured.');
        }

        return str_replace('\\n', "\n", $privateKey);
    }

    private function appId(): string
    {
        $appId = (string) config('services.jitsi.app_id');

        if ($appId === '' || str_starts_with($appId, 'vpaas-magic-cookie-')) {
            return $appId;
        }

        return 'vpaas-magic-cookie-'.$appId;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }
}
