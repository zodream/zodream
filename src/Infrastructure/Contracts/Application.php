<?php
declare(strict_types=1);
namespace Zodream\Infrastructure\Contracts;

interface Application extends Container {

    public function boot();

    public function setLocale(string $locale): void;

    public function getLocale(): string;

    public function alias(string $abstract, string $alias);
    /**
     * 全局共用一个实例
     */
    public function singleton(mixed $abstract, mixed $concrete = null);
    /**
     * 全局共用一个实例
     */
    public function singletonIf(mixed $abstract, mixed $concrete = null);
    /**
     * 全局共用一个实例
     */
    public function instance(string $abstract, mixed $instance);
    /**
     * 注入一次 实例化一次
     */
    public function transient(mixed $abstract, mixed $concrete = null);
    /**
     * 注入一次 实例化一次
     */
    public function transientIf(mixed $abstract, mixed $concrete = null);
    /**
     * 一个请求实例化一次
     */
    public function scoped(mixed $abstract, mixed $concrete = null);
    /**
     * 一个请求实例化一次
     */
    public function scopedIf(mixed $abstract, mixed $concrete = null);

    public function middleware(mixed ...$middlewares);

    public function listen(): void;

}