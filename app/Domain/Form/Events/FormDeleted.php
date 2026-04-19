<?php

namespace Domain\Form\Events;

final class FormDeleted
{
    public function __construct(
        public readonly int $formId
    ) {}
}
