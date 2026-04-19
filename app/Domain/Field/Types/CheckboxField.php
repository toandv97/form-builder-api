<?php

namespace Domain\Field\Types;

use Domain\Field\Contracts\FieldTypeInterface;

class CheckboxField implements FieldTypeInterface
{
    public function supports(string $type): bool { return $type === 'checkbox'; }

    public function getValidationRules(array $config): array
    {
        $rules = [];
        if ($config['required'] ?? false) $rules[] = 'required';

        return $rules;
    }

    public function transform(mixed $value, array $fieldConfig): mixed
    {
        return is_array($value) ? array_values(array_unique($value)) : [];
    }
}
