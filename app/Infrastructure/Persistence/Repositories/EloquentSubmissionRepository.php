<?php


namespace Infrastructure\Persistence\Repositories;

use Domain\Submission\Entities\Submission;
use Domain\Submission\Repositories\SubmissionRepositoryInterface;

use Infrastructure\Persistence\Models\SubmissionModel;

use Domain\Submission\Exceptions\SubmissionNotFoundException;

use Carbon\Carbon;

class EloquentSubmissionRepository implements SubmissionRepositoryInterface
{
    public function findById($id): ?Submission
    {
        $model = SubmissionModel::find($id);

        return $model ? $this->toDomain($model) : null;
    }

    public function findByIdOrFail($id): Submission
    {
        $model = SubmissionModel::find($id);
        if (! $model) {
            throw new SubmissionNotFoundException("Submission not found: {$id}");
        }

        return $this->toDomain($model);
    }

    public function findAll(array $filters = [], int $perPage = 15): mixed
    {
        $query = SubmissionModel::query();

        if (isset($filters['form_id'])) {
            $query->where('form_id', $filters['form_id']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->latest('created_at')->paginate($perPage);
    }

    public function save(Submission $submission): void
    {
        $model = SubmissionModel::firstOrNew(['id' => $submission->getId()]);
        $model->fill([
            'form_id'         => $submission->getFormId(),
            'form_version_id' => $submission->getFormVersion(),
            'form_snapshot'   => json_encode($submission->getFormSnapshot()),
            'raw_data'        => json_encode($submission->getRawData()),
            'processed_data'  => json_encode($submission->getProcessedData()),
            'status'          => $submission->getStatus()->getValue(),
        ]);

        $model->save();

        $submission->setId($model->id);
    }

    private function toDomain(SubmissionModel $model): Submission
    {
        return Submission::create(
            id: $model->id,
            formId: $model->form_id,
            formVersion: $model->form_version_id,
            formSnapshot: $model->schema_snapshot ?? [],
            rawData: json_decode($model->raw_data ?? [], true),
            processedData: json_decode($model->processed_data ?? [], true),
            actorId: $model->created_by,
            submittedAt: $model->created_at,
        );
    }
}
