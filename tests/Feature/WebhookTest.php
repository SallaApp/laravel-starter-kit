<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WebhookTest extends TestCase
{
    private const PAYLOAD = ['event' => 'app.installed', 'merchant' => 1, 'data' => ['id' => 1]];

    public function test_it_accepts_the_configured_secret(): void
    {
        config(['services.salla.webhook_secret' => 'the-secret']);

        $this->postJson('/webhook', self::PAYLOAD, ['Authorization' => 'the-secret'])
            ->assertOk()
            ->assertSee('OK');
    }

    /** SAL-12491: a webhook without the right secret is refused, also when no secret is set. */
    #[DataProvider('rejectedCalls')]
    public function test_it_rejects_a_call_without_the_right_secret(?string $secret, array $headers): void
    {
        config(['services.salla.webhook_secret' => $secret]);

        $this->postJson('/webhook', self::PAYLOAD, $headers)->assertForbidden();
    }

    public static function rejectedCalls(): array
    {
        return [
            'secret not set, no header' => [null, []],
            'secret not set, empty header' => [null, ['Authorization' => '']],
            'secret empty, no header' => ['', []],
            'secret empty, empty header' => ['', ['Authorization' => '']],
            'secret set, no header' => ['the-secret', []],
            'secret set, wrong header' => ['the-secret', ['Authorization' => 'wrong']],
        ];
    }
}
