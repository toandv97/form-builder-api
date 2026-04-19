<?php

namespace Application\Form\Commands;

class DeleteFieldCommand
{
    public function __construct(
        public readonly int  $formId,
        public readonly int  $fieldId
    ) {}
}

