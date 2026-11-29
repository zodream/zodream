<?php
declare(strict_types=1);
namespace Zodream\Infrastructure\Contracts;

interface Disposable {

    public function dispose(): void;
}