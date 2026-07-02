<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Tests;

use NexMailPro\Laravel\NexMailProManager;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(\NexMailPro\Laravel\NexMailProServiceProvider::class)]
final class ServiceProviderTest extends TestCase
{
    public function testServiceProviderRegistersBindingsAndDefaultConfig(): void
    {
        self::assertTrue($this->app->bound(NexMailProManager::class));
        self::assertTrue($this->app->bound('nexmailpro'));
        self::assertSame('https://nexmailpro.com/api/v1', config('nexmailpro.base_url'));

        $manager = $this->app->make(NexMailProManager::class);

        self::assertInstanceOf(NexMailProManager::class, $manager);
        self::assertSame($manager, $this->app->make('nexmailpro'));
    }
}
