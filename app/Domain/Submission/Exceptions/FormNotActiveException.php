<?php

namespace Domain\Submission\Exceptions;

use RuntimeException;

final class FormNotActiveException extends RuntimeException
{
    public static function withId(string $id): self
    {
        return new self("Form [{$id}] is not active and cannot accept submissions.");
    }
}
