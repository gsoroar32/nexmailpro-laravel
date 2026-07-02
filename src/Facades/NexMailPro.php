<?php

declare(strict_types=1);

namespace NexMailPro\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use NexMailPro\Laravel\NexMailProManager;

final class NexMailPro extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return NexMailProManager::class;
    }
}
