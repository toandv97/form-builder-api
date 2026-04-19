<?php

declare(strict_types=1);

namespace Domain\Form\Repositories;

use Domain\Form\Entities\Form;
use Domain\Form\Entities\Field;
use Infrastructure\Persistence\Models\FormVersionModel;

interface FormRepositoryInterface
{
    public function findById($id): ?Form;
    public function findByIdOrFail($id): Form;
    public function findAllActive(): array;
    public function findAll(array $filters = [], int $perPage = 15): mixed;

    public function findFieldById($formId, $fieldId): ?Field;
    public function save(Form $form): void;
    public function delete(Form $form): void;
    public function saveField($formId, Field $field): void;
    public function deleteField($formId, $fieldId): void;
    public function getActiveVersion($formId): FormVersionModel; 
}
