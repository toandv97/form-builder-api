<?php

namespace Application\Form\Commands;

class AddFieldCommand
{
    public function __construct(
        public readonly int     $formId,
        public readonly string  $label,
        public readonly string  $placeholder,
        public readonly string  $alias,
        public readonly string  $type,
        public readonly bool    $required,
        public readonly mixed   $defaultValue,
        public readonly array   $validationRules,
        public readonly array   $additionalSettings,
        public readonly ?array  $conditionalLogic,
        public readonly int     $order
    ) {}
}
