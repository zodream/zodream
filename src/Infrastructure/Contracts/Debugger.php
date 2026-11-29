<?php
declare(strict_types=1);
namespace Zodream\Infrastructure\Contracts;

use Throwable;

interface Debugger {
    public function exceptionHandler(Throwable $exception, bool $exit = true);
}