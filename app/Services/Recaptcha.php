<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/** Google reCAPTCHA v2 checkbox. Fails closed: no keys or no answer means no submission. */
class Recaptcha
{
    private const TEST_SITE_KEY = '6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI';

    public function passes(?string $response, ?string $ip): bool
    {
        $secret = config('site.recaptcha.secret');
        if (! $secret || ! $response) {
            return false;
        }
        if (app()->isProduction() && config('site.recaptcha.site_key') === self::TEST_SITE_KEY) {
            Log::error('reCAPTCHA test keys are configured in production.');

            return false;
        }

        try {
            return (bool) Http::asForm()->timeout(10)
                ->post('https://www.google.com/recaptcha/api/siteverify', ['secret' => $secret, 'response' => $response, 'remoteip' => $ip])
                ->json('success');
        } catch (\Throwable $e) {
            Log::warning('reCAPTCHA verification unreachable: '.$e->getMessage());

            return false;
        }
    }
}
