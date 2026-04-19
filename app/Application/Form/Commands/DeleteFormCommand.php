<?php

namespace Application\Form\Commands;

class DeleteFormCommand
{
    public function __construct(
        public readonly int  $formId
    ) {}
}

