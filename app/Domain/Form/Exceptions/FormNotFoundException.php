<?php


namespace Domain\Form\Exceptions;

use RuntimeException;

final class InvalidFormStatusTransitionException extends RuntimeException {}

final class FormNotFoundException extends RuntimeException
{
    public static function withId(string $id): self
    {
        return new self("Form not found: {$id}");
    }
}

final class FieldNotFoundException extends RuntimeException
{
    public static function withId(string $fieldId, string $formId): self
    {
        return new self("Field [{$fieldId}] not found in form [{$formId}]");
    }
}

