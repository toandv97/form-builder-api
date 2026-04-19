<?php

namespace Domain\Submission\Exceptions;

use RuntimeException;

final class SubmissionException extends RuntimeException
{
    public function __construct(
        string $message,
        private readonly array $errors,
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}
