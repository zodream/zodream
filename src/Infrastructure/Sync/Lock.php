<?php
declare(strict_types=1);
namespace Zodream\Infrastructure\Sync;

use Closure;
use Override;
use Zodream\Disk\Directory;
use ReflectionFunction;
use Zodream\Infrastructure\Contracts\Disposable;

final class Lock implements Disposable {

    private array $items = [];
    private readonly Directory $directory;

    public function __construct() {
        $this->directory = app_path()->childDirectory(config('cache.directory', 'data/cache/'));
    }

    private function openFile(string $key): mixed {
        if (isset($this->items[$key]) && is_resource($this->items[$key])) {
            return $this->items[$key];
        }
        return $this->items[$key] = fopen($this->directory->file(sha1($key)).'.lock', 'c');
    }
    /**
     * 加锁，或临时加锁
     * @param string|Closure $key 匿名方法为临时加锁，执行往后解除
     */
    public function lock(string|Closure $key): void {
        if (is_string($key)) {
            if (!flock($this->openFile($key), \LOCK_EX)) {
                throw new LockException(__('Failed to lock the file'));
            }
            return;
        }
        $ref = new ReflectionFunction($key);
        $id = $ref->getFileName() . ':' . $ref->getEndLine();
        if ($this->tryLock($id)) {
            call_user_func($key);
            $this->unlock($id);
        }

    }
    /**
     * 解除锁定
     * @param string $key
     */
    public function unlock(string $key): void {
        if ($this->items[$key]) {
            flock($this->items[$key], \LOCK_UN);
            unset($this->items[$key]);
        }
    }
    /**
     * 尝试加锁
     * @param string $key
     * @return bool 是否加锁成功
     */
    public function tryLock(string $key): bool {
        return flock($this->openFile($key), \LOCK_EX);
    }

    #[Override]
    public function dispose(): void
    {
        foreach ($this->items as $handle) {
            if (!is_resource($handle)) {
                continue;
            }
            flock($handle, \LOCK_UN);
            fclose($handle);
        }
        $this->items = [];
    }
}