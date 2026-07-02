<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Commands;

use Illuminate\Console\Command;
use NexMailPro\Laravel\NexMailProManager;
use NexMailPro\PhpSdk\Exception\ApiException;
use Throwable;

final class TestEmailCommand extends Command
{
    protected $signature = 'nexmailpro:test {email : The email address to verify}';

    protected $description = 'Verify an email address with the NexMailPro API.';

    public function handle(NexMailProManager $manager): int
    {
        try {
            $response = $manager->verifyEmail((string) $this->argument('email'), [
                'source' => 'artisan-command',
            ]);

            $json = json_encode($response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

            $this->line($json !== false ? $json : var_export($response, true));

            return self::SUCCESS;
        } catch (ApiException $exception) {
            $this->error(sprintf(
                'NexMailPro API request failed with status %d.',
                $exception->statusCode()
            ));
            $this->line($exception->responseBody());

            return self::FAILURE;
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }
    }
}
