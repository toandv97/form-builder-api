<?php

namespace Domain\Form\ValueObjects;

use InvalidArgumentException;

final class FieldType
{
    private const VALID = ['text','number','date','select','checkbox','textarea','file'];

    private function __construct(private readonly string $value) {}

    public static function fromString(string $v): self {
        if (!in_array($v, self::VALID, true)) throw new InvalidArgumentException("Invalid field type: $v");

        return new self($v);
    }
    public function getValue(): string { return $this->value; }
    public static function validTypes(): array { return self::VALID; }
}

?>
