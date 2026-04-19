<?php

namespace Application\Form\Commands;

class UpdateFormCommand
{
    public function __construct(
        public readonly int $formId,
        public readonly string  $title,
        public readonly ?string $description,
        public readonly ?string $status
    ) {}
}
