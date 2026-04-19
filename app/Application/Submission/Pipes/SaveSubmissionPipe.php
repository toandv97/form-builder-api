<?php

namespace Application\Submission\Pipes;

use Closure;
use Domain\Submission\Repositories\SubmissionRepositoryInterface;

use Domain\Submission\Entities\Submission;
use Application\Submission\Commands\SubmitFormCommand;

class SaveSubmissionPipe
{
    public function __construct(private SubmissionRepositoryInterface $repo){}

    public function handle(SubmitFormCommand $cmd, Closure $next)
    {

        $submission = Submission::create(
            id: null,
            formId: $cmd->formVersion->form_id,
            formVersion: $cmd->formVersion->id,
            formSnapshot: $cmd->formVersion->schema_snapshot,
            rawData: $cmd->rawData,
            processedData: $cmd->transformedData
        );

        $this->repo->save($submission);

        return $submission;
    }
}
