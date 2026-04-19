<?php


namespace Domain\Form\Entities;

use Domain\Form\ValueObjects\FieldType;
use Domain\Form\ValueObjects\ConditionalLogic;
use Domain\Form\ValueObjects\ValidationRules;

class Field
{
    public function __construct(
        private ?int $id = null,
        private string $label,
        private string $alias,
        private ?string $placeholder,
        private FieldType $type,
        private bool $required,
        private mixed $defaultValue,
        private ValidationRules $validationRules,
        private array $additionalSettings,        // type-specific config (minLength, options, etc.)
        private ?ConditionalLogic $conditionalLogic,
        private int $order,
    ) {}

    public static function create(
        ?int $id = null,
        string $label,
        string $alias,
        ?string $placeholder,
        FieldType $type,
        bool $required,
        mixed $defaultValue,
        ValidationRules $validationRules,
        array $additionalSettings,
        ?ConditionalLogic $conditionalLogic,
        int $order,
    ): self {
        return new self(
            id: $id,
            label: $label,
            alias: $alias,
            placeholder: $placeholder,
            type: $type,
            required: $required,
            defaultValue: $defaultValue,
            validationRules: $validationRules,
            additionalSettings: $additionalSettings,
            conditionalLogic: $conditionalLogic,
            order: $order
        );
    }

    public function update(
        string $label,
        string $alias,
        ?string $placeholder,
        bool $required,
        mixed $defaultValue,
        ValidationRules $validationRules,
        array $additionalSettings,
        ?ConditionalLogic $conditionalLogic,
        int $order,
    ): void {
        $this->label = $label;
        $this->alias = $alias;
        $this->placeholder = $placeholder;
        $this->required = $required;
        $this->defaultValue = $defaultValue;
        $this->validationRules = $validationRules;
        $this->additionalSettings = $additionalSettings;
        $this->conditionalLogic = $conditionalLogic;
        $this->order = $order;
    }

    public function setId($id) {
        if (!$this->id) {
            $this->id = $id;
        }
    }

    public function getId(): ?int { return $this->id; }
    public function getLabel(): string { return $this->label; }
    public function getAlias(): string { return $this->alias; }
    public function getPlaceholder(): ?string { return $this->placeholder; }
    public function getType(): FieldType { return $this->type; }
    public function isRequired(): bool { return $this->required; }
    public function getDefaultValue(): mixed { return $this->defaultValue; }
    public function getValidationRules(): ValidationRules { return $this->validationRules; }
    public function getAdditionalSettings(): ?array { return $this->additionalSettings; }
    public function getConditionalLogic(): ?ConditionalLogic { return $this->conditionalLogic; }
    public function getOrder(): int { return $this->order; }

    public function toArray(): array
    {
        return [
            'id'              => $this->id,
            'label'           => $this->label,
            'alias'           => $this->alias,
            'placeholder'     => $this->placeholder,
            'type'            => $this->type->getValue(),
            'required'        => $this->required,
            'defaultValue'    => $this->defaultValue,
            'validationRules' => $this->validationRules->toArray(),
            'additionalSettings'  => $this->additionalSettings,
            'conditionalLogic'=> $this->conditionalLogic?->toArray(),
            'order'           => $this->order,
        ];
    }
}

