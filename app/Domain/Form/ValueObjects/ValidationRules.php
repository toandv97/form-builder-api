<?php

namespace Domain\Form\ValueObjects;

final class ValidationRules
{
    private function __construct(private readonly array $rules) {}

    public static function fromArray(array $rules): self
    {
        return new self($rules);
    }

    public static function empty(): self
    {
        return new self([]);
    }

    public function toArray(): array { return $this->rules; }
    public function isEmpty(): bool  { return empty($this->rules); }

    public function has(string $rule): bool
    {
        return isset($this->rules[$rule]);
    }

    public function get(string $rule): mixed
    {
        return $this->rules[$rule] ?? null;
    }
}
