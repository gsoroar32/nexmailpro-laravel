<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Tests;

use NexMailPro\Laravel\Facades\NexMailPro;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(\NexMailPro\Laravel\Facades\NexMailPro::class)]
#[CoversClass(\NexMailPro\Laravel\Commands\TestEmailCommand::class)]
final class FacadeAndCommandTest extends TestCase
{
    public function testFacadeDelegatesToTheManager(): void
    {
        $manager = $this->makeManager([
            'success' => true,
            'data' => [
                'status' => 'valid',
            ],
        ]);

        $this->bindManager($manager);

        $response = NexMailPro::verifyEmail('test@gmail.com');

        self::assertSame('valid', data_get($response, 'data.status'));
    }

    public function testArtisanCommandPrintsTheVerificationResponse(): void
    {
        $manager = $this->makeManager([
            'success' => true,
            'message' => 'Verification completed',
            'data' => [
                'email' => 'test@gmail.com',
                'status' => 'valid',
            ],
        ]);

        $this->bindManager($manager);

        $this->artisan('nexmailpro:test', [
            'email' => 'test@gmail.com',
        ])
            ->expectsOutputToContain('"status": "valid"')
            ->assertSuccessful();
    }
}
