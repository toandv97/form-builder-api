<?php

namespace Domain\Form\Events;


final class FormCreated
{
    public function __construct(
        public readonly int $formId,
        public readonly string $title,
        public readonly \DateTimeImmutable $occurredAt = new \DateTimeImmutable(),
    ) {}
}

