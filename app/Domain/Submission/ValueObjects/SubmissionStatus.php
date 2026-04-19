<?php

namespace Domain\Submission\ValueObjects;

final class SubmissionStatus
{
    private const QUEUED    = 'queued';
    private const PROCESSED = 'processed';
    private const FAILED    = 'failed';

    private function __construct(private readonly string $value) {}

    public static function queued(): self    { return new self(self::QUEUED); }
    public static function processed(): self { return new self(self::PROCESSED); }
    public static function failed(): self    { return new self(self::FAILED); }

    public static function fromString(string $value): self
    {
        return new self($value);
    }

    public function getValue(): string   { return $this->value; }
    public function isQueued(): bool     { return $this->value === self::QUEUED; }
    public function isProcessed(): bool  { return $this->value === self::PROCESSED; }
    public function isFailed(): bool     { return $this->value === self::FAILED; }
}
