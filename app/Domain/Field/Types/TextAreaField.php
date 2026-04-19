<?php

namespace Domain\Field\Types;

use Domain\Field\Contracts\FieldTypeInterface;

class TextAreaField implements FieldTypeInterface
{
    public function supports(string $type): bool { return $type === 'textarea'; }

    public function getValidationRules(array $config): array
    {
        $rules = ['string'];
        if ($config['required'] ?? false) $rules[] = 'required';
        if ($min = $config['validation_rules']['min'] ?? null) $rules[] = "min:$min";
        if ($max = $config['validation_rules']['max'] ?? null) $rules[] = "max:$max";

        return $rules;
    }

    public function transform(mixed $value, array $fieldConfig): mixed
    {
        return $value !== null ? trim((string) $value) : null;
    }
}
