<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TurnstileService
{
    private const VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public function verify(string $token, ?string $remoteIp = null): bool
    {
        $secretKey = config('turnstile.secret_key');
        if (empty($secretKey)) {
            return true;
        }

        $response = Http::asForm()->post(self::VERIFY_URL, [
            'secret' => $secretKey,
            'response' => $token,
            'remoteip' => $remoteIp,
        ]);

        if (!$response->successful()) {
            return false;
        }

        $data = $response->json();

        return ($data['success'] ?? false) === true;
    }
}
