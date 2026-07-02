<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Tests;

use NexMailPro\Laravel\NexMailProManager;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(NexMailProManager::class)]
final class ManagerTest extends TestCase
{
    public function testVerifyEmailNormalizesTheConfiguredApiBaseUrl(): void
    {
        $capturedUrl = null;
        $capturedBody = null;
        $capturedTimeout = null;

        $manager = $this->makeManager([
            'success' => true,
            'data' => [
                'status' => 'valid',
            ],
        ], spy: function (string $url, array $headers, string $body, int $timeout) use (&$capturedUrl, &$capturedBody, &$capturedTimeout): void {
            $capturedUrl = $url;
            $capturedBody = $body;
            $capturedTimeout = $timeout;
            self::assertSame('Bearer test-api-key', $headers['Authorization']);
        });

        $response = $manager->verifyEmail('test@gmail.com', [
            'source' => 'signup-form',
        ]);

        self::assertTrue($response['success']);
        self::assertSame('https://nexmailpro.com/api/v1/verify/email', $capturedUrl);
        self::assertSame(15, $capturedTimeout);
        self::assertSame([
            'source' => 'signup-form',
            'email' => 'test@gmail.com',
        ], json_decode((string) $capturedBody, true, flags: JSON_THROW_ON_ERROR));
    }

    public function testManagerCanSwapTheUnderlyingSdkClient(): void
    {
        $manager = new NexMailProManager((array) config('nexmailpro'));

        $replacement = $this->makeManager([
            'success' => true,
            'data' => [
                'status' => 'valid',
            ],
        ])->client();

        $manager->swapClient($replacement);

        self::assertSame('valid', data_get($manager->verifyEmail('swap@example.com'), 'data.status'));
    }
}
