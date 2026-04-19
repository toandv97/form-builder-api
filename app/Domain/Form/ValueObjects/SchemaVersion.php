<?php

namespace Domain\Form\ValueObjects;

final class SchemaVersion
{
    private function __construct(private readonly int $value) {}
    public static function initial(): self { return new self(1); }
    public static function fromInt(int $v): self { return new self($v); }
    public function next(): self { return new self($this->value + 1); }
    public function getValue(): int { return $this->value; }
    public function equals(self $other): bool { return $this->value === $other->value; }
}
