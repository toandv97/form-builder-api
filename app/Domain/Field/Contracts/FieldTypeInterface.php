<?php

namespace Domain\Field\Contracts;

interface FieldTypeInterface
{
    /**
     * Return rules for Laravel Validator.
     */
    public function getValidationRules(array $config): array;
    public function transform(mixed $value, array $fieldConfig): mixed;
    public function supports(string $type): bool;
}
