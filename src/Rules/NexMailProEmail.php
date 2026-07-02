<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use NexMailPro\Laravel\NexMailProManager;
use NexMailPro\PhpSdk\Exception\NexMailProException;

final class NexMailProEmail implements ValidationRule
{
    public function __construct(
        private readonly ?NexMailProManager $manager = null,
        private readonly bool $allowRisky = false,
    ) {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            $fail('The ' . $attribute . ' must be a valid email address.');

            return;
        }

        $email = trim($value);

        if ($email === '') {
            return;
        }

        try {
            $response = $this->manager()->verifyEmail($email);
        } catch (NexMailProException|\Throwable) {
            $fail('The ' . $attribute . ' could not be validated by NexMailPro.');

            return;
        }

        $status = strtolower((string) data_get($response, 'data.status', ''));

        if ($status === 'valid') {
            return;
        }

        if ($this->allowRisky && $status === 'risky') {
            return;
        }

        if ($status === 'risky') {
            $fail('The ' . $attribute . ' was marked as risky by NexMailPro.');

            return;
        }

        if ($status === 'invalid') {
            $fail('The ' . $attribute . ' was marked as invalid by NexMailPro.');

            return;
        }

        $fail('The ' . $attribute . ' could not be verified as a valid email address.');
    }

    private function manager(): NexMailProManager
    {
        return $this->manager ?? app(NexMailProManager::class);
    }
}
