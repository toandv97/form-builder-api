<?php

namespace Domain\Field\Types;

use Domain\Field\Contracts\FieldTypeInterface;

class TextField implements FieldTypeInterface
{
    public function supports(string $type): bool { return $type === 'text'; }

    public function getValidationRules(array $config): array
    {
        $rules = ['string'];
        if ($config['required'] ?? false) $rules[] = 'required';

        return $rules;
    }

    public function transform(mixed $value, array $fieldConfig): mixed
    {
        return $value !== null ? trim((string) $value) : null;
    }
}
