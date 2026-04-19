<?php

namespace Domain\Submission\Exceptions;

use RuntimeException;

final class SubmissionNotFoundException extends RuntimeException
{
    public static function withId(string $id): self
    {
        return new self("Submission not found: {$id}");
    }
}
