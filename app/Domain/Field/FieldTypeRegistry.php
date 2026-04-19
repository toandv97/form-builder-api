<?php

namespace Domain\Field;

use Domain\Field\Contracts\FieldTypeInterface;
use Domain\Field\Types\{
	TextField, TextAreaField, NumberField,
	DateField, CheckboxField, FileField, SelectField
};

use RuntimeException;

/**
 * Registry pattern: maps field type string -> Strategy.
 * Adding a new type = register a new strategy. Zero existing code changes.
 */
class FieldTypeRegistry
{
    /**
	 * @var FieldTypeInterface[]
	 * 
	 * */
    private array $fieldTypes = [];

    public function register(FieldTypeInterface $type): void
    {
        $this->fieldTypes[] = $type;
    }

    public function resolve(string $type): FieldTypeInterface
    {
        foreach ($this->fieldTypes as $fieldType) {
            if ($fieldType->supports($type)) {
                return $fieldType;
            }
        }
        throw new RuntimeException("No strategy found for field type: $type");
    }

    public static function withDefaults(): self
    {
        $registry = new self();
        $registry->register(new TextField());
        $registry->register(new TextareaField());
        $registry->register(new NumberField());
        $registry->register(new DateField());
        $registry->register(new SelectField());
        $registry->register(new CheckboxField());
        $registry->register(new FileField());

        return $registry;
    }
}
