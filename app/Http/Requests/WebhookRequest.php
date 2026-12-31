<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WebhookRequest extends FormRequest
{
    public function authorize(): bool
    {
        $secret = (string) config('services.salla.webhook_secret');

        // Fail closed: when no secret is set, a missing or empty header must not match it.
        return $secret !== '' && hash_equals($secret, (string) $this->header('Authorization'));
    }

    public function rules(): array
    {
        return [
            'event' => ['required'],
            'merchant' => ['required'],
            'data' => ['required'],
        ];
    }
}
