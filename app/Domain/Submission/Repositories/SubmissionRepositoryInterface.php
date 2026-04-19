<?php

namespace Domain\Submission\Repositories;

use Domain\Submission\Entities\Submission;

interface SubmissionRepositoryInterface
{
    public function findById($id): ?Submission;
    public function findByIdOrFail($id): Submission;
    public function findAll(array $filters = [], int $perPage = 15): mixed;
    public function save(Submission $submission): void;
}

?>

