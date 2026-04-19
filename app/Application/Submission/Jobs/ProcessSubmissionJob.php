<?php

namespace Application\Submission\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Domain\Submission\Repositories\SubmissionRepositoryInterface;
use Illuminate\Support\Facades\Log;

class ProcessSubmissionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public function __construct(private readonly string $submissionId) {}

    public function handle(SubmissionRepositoryInterface $repo): void
    {
        $submission = $repo->findByIdOrFail($this->submissionId);

        try {
            // Business processing: notifications, integrations, webhooks, etc.
            // Extendable: inject additional processors here via DI or Strategy
            Log::info("Processing submission: {$this->submissionId}");

            $submission->markAsProcessed();
            $repo->save($submission);

        } catch (\Throwable $e) {
            $submission->markAsFailed();
            $repo->save($submission);
            Log::error("Submission processing failed: {$this->submissionId}", ['error' => $e->getMessage()]);
            throw $e;
        }
    }
}
