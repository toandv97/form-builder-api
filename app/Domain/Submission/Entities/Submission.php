<?php

namespace Domain\Submission\Entities;


use Domain\Submission\ValueObjects\SubmissionStatus;
use Carbon\Carbon;

class Submission
{
    private function __construct(
        private ?int         $id = null,
        private readonly int          $formId,
        private readonly int          $formVersion,
        private readonly array        $formSnapshot,
        private readonly array        $rawData,
        private readonly array        $processedData,
        private SubmissionStatus      $status,
        private readonly ?int         $actorId,
        private readonly Carbon       $submittedAt,
    ) {}

    public static function create(
        $id = null,
        int          $formId,
        int          $formVersion,
        array        $formSnapshot,
        array        $rawData,
        array        $processedData,
        ?int         $actorId = 0,
        ?Carbon      $submittedAt = null,
    ): self {
        return new self(
            id:             $id,
            formId:         $formId,
            formVersion:    $formVersion,
            formSnapshot:   $formSnapshot,
            rawData:        $rawData,
            processedData:  $processedData,
            status:         SubmissionStatus::queued(),
            actorId:        $actorId,
            submittedAt:    $submittedAt ?: Carbon::now(),
        );
    }

    /**
     * Reconstruct from persistence (all fields, including status + submittedAt).
     */
    public static function reconstitute(
        int              $id,
        int              $formId,
        int              $formVersion,
        array            $formSnapshot,
        array            $rawData,
        array            $processedData,
        SubmissionStatus $status,
        ?string          $actorId,
        Carbon           $submittedAt,
    ): self {
        return new self(
            id:             $id,
            formId:         $formId,
            formVersion:    $formVersion,
            formSnapshot:   $formSnapshot,
            rawData:        $rawData,
            processedData:  $processedData,
            status:         $status,
            actorId:        $actorId,
            submittedAt:    $submittedAt,
        );
    }

    public function markAsProcessed(): void { $this->status = SubmissionStatus::processed(); }
    public function markAsFailed(): void    { $this->status = SubmissionStatus::failed(); }

    public function setId($id) {
        if (!$this->id) {
            $this->id = $id;
        }
    }

    // ── Getters ───────────────────────────────────────────────────────────────

    public function getId(): ?int                 { return $this->id; }
    public function getFormId(): int              { return $this->formId; }
    public function getFormVersion(): int         { return $this->formVersion; }
    public function getFormSnapshot(): array      { return $this->formSnapshot; }
    public function getRawData(): array           { return $this->rawData; }
    public function getProcessedData(): array     { return $this->processedData; }
    public function getStatus(): SubmissionStatus { return $this->status; }
    public function getActorId(): ?string         { return $this->actorId; }
    public function getSubmittedAt(): Carbon      { return $this->submittedAt; }
}

