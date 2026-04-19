<?php

namespace Domain\Form\Events;

final class FormUpdated
{
    public function __construct(
        public readonly int $formId,
        public readonly string $newTitle,
        public readonly \DateTimeImmutable $occurredAt = new \DateTimeImmutable(),
    ) {}
}
