<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Tests;

use Illuminate\Support\Facades\Validator;
use NexMailPro\Laravel\Rules\NexMailProEmail;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(NexMailProEmail::class)]
final class ValidationRuleTest extends TestCase
{
    public function testValidationRulePassesForValidEmails(): void
    {
        $manager = $this->makeManager([
            'success' => true,
            'data' => [
                'status' => 'valid',
            ],
        ]);

        $validator = Validator::make([
            'email' => 'test@gmail.com',
        ], [
            'email' => ['required', 'email', new NexMailProEmail($manager)],
        ]);

        self::assertFalse($validator->fails());
    }

    public function testValidationRuleFailsForInvalidEmails(): void
    {
        $manager = $this->makeManager([
            'success' => true,
            'data' => [
                'status' => 'invalid',
            ],
        ]);

        $validator = Validator::make([
            'email' => 'test@gmail.com',
        ], [
            'email' => ['required', 'email', new NexMailProEmail($manager)],
        ]);

        self::assertTrue($validator->fails());
        self::assertSame(
            'The email was marked as invalid by NexMailPro.',
            $validator->errors()->first('email')
        );
    }

    public function testValidationRuleCanOptionallyAllowRiskyEmails(): void
    {
        $manager = $this->makeManager([
            'success' => true,
            'data' => [
                'status' => 'risky',
            ],
        ]);

        $validator = Validator::make([
            'email' => 'test@gmail.com',
        ], [
            'email' => ['required', 'email', new NexMailProEmail($manager, allowRisky: true)],
        ]);

        self::assertFalse($validator->fails());
    }
}
