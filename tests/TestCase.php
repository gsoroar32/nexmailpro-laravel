<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Tests;

use NexMailPro\Laravel\NexMailProManager;
use NexMailPro\Laravel\NexMailProServiceProvider;
use NexMailPro\PhpSdk\Client;
use NexMailPro\PhpSdk\Http\TransportInterface;
use NexMailPro\PhpSdk\Http\TransportResponse;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            NexMailProServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app): array
    {
        return [
            'NexMailPro' => \NexMailPro\Laravel\Facades\NexMailPro::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('nexmailpro.api_key', 'test-api-key');
        $app['config']->set('nexmailpro.base_url', 'https://nexmailpro.com/api/v1');
        $app['config']->set('nexmailpro.timeout', 15);
        $app['config']->set('nexmailpro.headers', []);
    }

    /**
     * @param array<string, mixed> $response
     * @param callable(string, array<string, string>, string, int): void|null $spy
     */
    protected function makeManager(
        array $response,
        int $statusCode = 200,
        ?callable $spy = null,
        ?array $config = null,
    ): NexMailProManager {
        $body = json_encode($response, JSON_UNESCAPED_SLASHES);

        if ($body === false) {
            throw new \RuntimeException('Failed to encode fake response.');
        }

        return $this->makeManagerFromBody($body, $statusCode, $spy, $config);
    }

    /**
     * @param callable(string, array<string, string>, string, int): void|null $spy
     * @param array<string, mixed>|null $config
     */
    protected function makeManagerFromBody(
        string $body,
        int $statusCode = 200,
        ?callable $spy = null,
        ?array $config = null,
    ): NexMailProManager {
        $transport = new class($body, $statusCode, $spy) implements TransportInterface {
            /**
             * @param callable(string, array<string, string>, string, int): void|null $spy
             */
            public function __construct(
                private readonly string $body,
                private readonly int $statusCode,
                private readonly mixed $spy,
            ) {
            }

            public function post(string $url, array $headers, string $body, int $timeout): TransportResponse
            {
                if ($this->spy !== null) {
                    ($this->spy)($url, $headers, $body, $timeout);
                }

                return new TransportResponse($this->statusCode, $this->body);
            }
        };

        return new NexMailProManager(
            config: $config ?? (array) config('nexmailpro'),
            transport: $transport,
        );
    }

    protected function bindManager(NexMailProManager $manager): void
    {
        $this->app->instance(NexMailProManager::class, $manager);
        $this->app->instance(Client::class, $manager->client());
    }
}
