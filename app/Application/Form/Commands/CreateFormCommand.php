<?php

namespace Application\Form\Commands;

class CreateFormCommand
{
    public function __construct(
        public readonly string  $title,
        public readonly ?string $description,
    ) {}
}
