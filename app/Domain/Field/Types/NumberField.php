<?php

namespace Domain\Field\Types;

use Domain\Field\Contracts\FieldTypeInterface;

class NumberField implements FieldTypeInterface
{
    public function supports(string $type): bool { return $type === 'number'; }

    public function getValidationRules(array $config): array
    {
        $rules = ['numeric'];
        if ($config['required'] ?? false) $rules[] = 'required';
        return $rules;
    }

    public function transform(mixed $value, array $fieldConfig): mixed
    {
        if ($value === null) return null;
        $step = $fieldConfig['step'] ?? null;
        
        return ($step && floor($step) == $step) ? (int) $value : (float) $value;
    }

}
