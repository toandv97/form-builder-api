<?php

namespace Domain\Form\ValueObjects;

use InvalidArgumentException;

// ---------- FormStatus ----------
final class FormStatus
{
    private const DRAFT    = 'draft';
    private const ACTIVE   = 'active';
    private const ARCHIVED = 'archived';
    private const VALID    = [self::DRAFT, self::ACTIVE, self::ARCHIVED];

    private function __construct(private readonly string $value) {}

    public static function draft(): self    { return new self(self::DRAFT); }
    public static function active(): self   { return new self(self::ACTIVE); }
    public static function archived(): self { return new self(self::ARCHIVED); }
    public static function fromString(string $v): self {
        if (!in_array($v, self::VALID, true)) throw new InvalidArgumentException("Invalid form status: $v");
        
        return new self($v);
    }
    public function getValue(): string  { return $this->value; }
    public function isDraft(): bool     { return $this->value === self::DRAFT; }
    public function isActive(): bool    { return $this->value === self::ACTIVE; }
    public function isArchived(): bool  { return $this->value === self::ARCHIVED; }
}
