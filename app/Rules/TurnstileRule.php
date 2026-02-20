<?php

namespace App\Rules;

use App\Services\TurnstileService;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TurnstileRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!config('turnstile.enabled') || empty(config('turnstile.secret_key')) || empty(config('turnstile.site_key'))) {
            return;
        }

        if (empty($value)) {
            $fail(__('auth.turnstile_required'));
            return;
        }

        $service = app(TurnstileService::class);
        if (!$service->verify($value, request()->ip())) {
            $fail(__('auth.turnstile_failed'));
        }
    }
}
