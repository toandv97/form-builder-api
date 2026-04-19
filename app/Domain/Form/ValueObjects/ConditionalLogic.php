<?php

namespace Domain\Form\ValueObjects;

use InvalidArgumentException;

final class ConditionalLogic
{
    private const OPERATORS = [
        'equals',
        'not_equals',
        'contains',
        'greater_than',
        'less_than',
        'is_empty',
        'is_not_empty',
    ];

    public function __construct(
        private readonly string $dependsOnFieldId,
        private readonly string $operator,
        private readonly mixed  $value,
    ) {
        if (! in_array($operator, self::OPERATORS, true)) {
            throw new InvalidArgumentException(
                "Invalid conditional operator: [{$operator}]. Valid: " . implode(', ', self::OPERATORS)
            );
        }
    }

    public static function fromArray(array $data): self
    {
        return new self(
            dependsOnFieldId: $data['dependsOn'],
            operator: $data['operator'],
            value: $data['value'] ?? null,
        );
    }

    /**
     * Evaluate whether this condition is met for the given dependent field value.
     */
    public function evaluate(mixed $fieldValue): bool
    {
        return match ($this->operator) {
            'equals'       => $fieldValue == $this->value,
            'not_equals'   => $fieldValue != $this->value,
            'contains'     => is_string($fieldValue) && str_contains($fieldValue, (string) $this->value),
            'greater_than' => is_numeric($fieldValue) && $fieldValue > $this->value,
            'less_than'    => is_numeric($fieldValue) && $fieldValue < $this->value,
            'is_empty'     => empty($fieldValue),
            'is_not_empty' => ! empty($fieldValue),
            default        => false,
        };
    }

    public function getDependsOnFieldId(): string { return $this->dependsOnFieldId; }
    public function getOperator(): string          { return $this->operator; }
    public function getValue(): mixed              { return $this->value; }

    public function toArray(): array
    {
        return [
            'dependsOn' => $this->dependsOnFieldId,
            'operator'  => $this->operator,
            'value'     => $this->value,
        ];
    }
}
