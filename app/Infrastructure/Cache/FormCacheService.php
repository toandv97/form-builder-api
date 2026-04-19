<?php

namespace Infrastructure\Cache;

use Illuminate\Contracts\Cache\Repository as CacheRepository;

class FormCacheService
{
    private const TTL = 3600; // 1 hour

    public function __construct(private readonly CacheRepository $cache) {}

    public function remember(string $formId, callable $callback): mixed
    {
        return $this->cache->remember(
            $this->key($formId),
            self::TTL,
            $callback
        );
    }

    public function invalidate($formId = null): void
    {
        if ($formId) {
            $this->cache->forget($this->key($formId));
        }
        $this->cache->forget($this->listKey());
    }

    public function rememberList(callable $callback): mixed
    {
        return $this->cache->remember($this->listKey(), self::TTL, $callback);
    }

    private function key(string $formId): string
    {
        return "form:schema:{$formId}";
    }

    private function listKey(): string
    {
        return "form:active:list";
    }
}
