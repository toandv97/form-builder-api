<?php

namespace Domain\Field\Types;

use Domain\Field\Contracts\FieldTypeInterface;

class DateField implements FieldTypeInterface
{
    public function supports(string $type): bool { return $type === 'date'; }

    public function getValidationRules(array $config): array
    {
        $rules = ['numeric'];
        if ($config['required'] ?? false) $rules[] = 'required';

        return $rules;
    }

    public function transform(mixed $value, array $fieldConfig): mixed
    {
        if ($value === null || $value === '') return null;
        $format = $fieldConfig['format'] ?? 'Y-m-d';
        $parsed = \DateTime::createFromFormat($format, (string)$value);

        return $parsed ? $parsed->format('Y-m-d') : $value; // normalize to Y-m-d internally
    }
}
