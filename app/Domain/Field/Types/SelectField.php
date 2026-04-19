<?php

namespace Domain\Field\Types;

use Domain\Field\Contracts\FieldTypeInterface;

class SelectField implements FieldTypeInterface
{
    public function supports(string $type): bool { return $type === 'select'; }

    public function getValidationRules(array $config): array
    {
        $options = array_keys($config['additional_settings']['options'] ?? []);
        $rules = ['string'];

        if ($config['required'] ?? false) $rules[] = 'required';
        if (!empty($options)) $rules[] = 'in:' . implode(',', $options);

        return $rules;
    }

    public function transform(mixed $value, array $fieldConfig): mixed
    {
        return $value;
    }
}

