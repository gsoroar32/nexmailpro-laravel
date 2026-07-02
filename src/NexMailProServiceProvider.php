<?php

declare(strict_types=1);

namespace NexMailPro\Laravel;

use Illuminate\Support\ServiceProvider;
use NexMailPro\Laravel\Commands\TestEmailCommand;
use NexMailPro\PhpSdk\Client;

final class NexMailProServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/nexmailpro.php', 'nexmailpro');

        $this->app->singleton(NexMailProManager::class, function ($app): NexMailProManager {
            return new NexMailProManager((array) $app['config']->get('nexmailpro', []));
        });

        $this->app->alias(NexMailProManager::class, 'nexmailpro');

        $this->app->singleton(Client::class, function ($app): Client {
            return $app->make(NexMailProManager::class)->client();
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/nexmailpro.php' => $this->resolveConfigPath('nexmailpro.php'),
            ], 'nexmailpro-config');

            $this->commands([
                TestEmailCommand::class,
            ]);
        }
    }

    private function resolveConfigPath(string $file): string
    {
        if (function_exists('config_path')) {
            return config_path($file);
        }

        return $this->app->basePath('config/' . $file);
    }
}
