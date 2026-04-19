<?php

namespace Infrastructure\Persistence\Repositories;

use Domain\Form\Entities\{Form, Field};
use Domain\Form\Repositories\FormRepositoryInterface;
use Domain\Form\ValueObjects\{FormStatus, FieldType, SchemaVersion, ValidationRules, ConditionalLogic};
use Infrastructure\Persistence\Models\{FormModel, FormFieldModel, FormVersionModel};

use RuntimeException;

class EloquentFormRepository implements FormRepositoryInterface
{
    public function findById($id): ?Form
    {
        $model = FormModel::with('fields')->find($id);

        return $model ? $this->toDomain($model) : null;
    }

    public function findByIdOrFail($id): Form
    {
        $model = FormModel::with('fields')->find($id);
        if (!$model) throw new RuntimeException("Form not found: $id");

        return $this->toDomain($model);
    }

    public function findAllActive(): array
    {
        return FormModel::with('fields')
            ->where('status', 'active')
            ->get()
            ->map(fn($m) => $this->toDomain($m))
            ->all();
    }

    public function findAll($filters = [], int $perPage = 15): array
    {
        $q = FormModel::with('fields');
        if (isset($filters['status'])) {
            $q->where('status', $filters['status']);
        }

        return $q->paginate($perPage)->toArray();
    }

    public function save(Form $form): void
    {
        $model = FormModel::firstOrNew(['id' => $form->getId()]);
        $model->fill([
            'title'           => $form->getTitle(),
            'description'     => $form->getDescription(),
            'status'          => $form->getStatus()->getValue(),
            'current_version' => $form->getCurrentVersion()->getValue(),
        ]);
        $model->save();

        $form->setId($model->id);

        // Save schema version snapshot when version bumped
        $versionExists = FormVersionModel::where('form_id', $form->getId())
            ->where('version', $form->getCurrentVersion()->getValue())
            ->exists();

        if (!$versionExists) {
            FormVersionModel::create([
                'form_id'         => $form->getId(),
                'version'         => $form->getCurrentVersion()->getValue(),
                'schema_snapshot' => $form->buildSchemaSnapshot(),
            ]);
        }
    }

    public function delete(Form $form): void
    {
        FormModel::find($form->getId())?->delete();
    }

    public function findFieldById($formId, $fieldId): ?Field
    {
        $model = FormFieldModel::where('form_id', $formId)
            ->where('id', $fieldId)
            ->first();

        return $model ? $this->fieldToDomain($model) : null;
    }

    public function saveField($formId, Field $field): void
    {
        $model = FormFieldModel::firstOrNew(['id' => $field->getId()]);
        $model->fill([
            'form_id'           => $formId,
            'label'             => $field->getLabel(),
            'alias'             => $field->getAlias(),
            'placeholder'       => $field->getPlaceholder(),
            'type'              => $field->getType()->getValue(),
            'required'          => $field->isRequired(),
            'default_value'     => $field->getDefaultValue(),
            'validation_rules'  => $field->getValidationRules()->toArray(),
            'additional_settings' => $field->getAdditionalSettings(),
            'conditional_logic' => $field->getConditionalLogic()?->toArray(),
            'order'             => $field->getOrder(),
        ]);
        $model->save();

        $field->setId($model->id);
    }

    public function deleteField($formId, $fieldId): void
    {
        FormFieldModel::where('form_id', $formId)
            ->where('id', $fieldId)
            ->delete();
    }

    public function getActiveVersion($formId): FormVersionModel
    {
        // Lấy version mới nhất của form đang active
        return FormVersionModel::where('form_id', $formId)
            ->orderBy('version', 'desc')
            ->first();
    }

    private function toDomain(FormModel $model): Form
    {
        $form = new Form(
            id: $model->id,
            title: $model->title,
            description: $model->description,
            status: FormStatus::fromString($model->status),
            currentVersion: SchemaVersion::fromInt($model->current_version)
        );

        $fields = [];
        foreach ($model->fields as $fieldModel) {
            $field = $this->fieldToDomain($fieldModel);
            $fields[$field->getId()] = $field;
        }
        $form->setFields($fields);

        return $form;
    }

    private function fieldToDomain(FormFieldModel $model): Field
    {
        $conditional = null;
        if (!empty($model->conditional_logic)) {
            try {
                $conditional = ConditionalLogic::fromArray($model->conditional_logic);
            } catch (\Throwable) {}
        }

        return Field::create(
            id: $model->id,
            label: $model->label,
            alias: $model->alias,
            placeholder: $model->placeholder,
            type: FieldType::fromString($model->type),
            required: (bool) $model->required,
            defaultValue: $model->default_value,
            validationRules: ValidationRules::fromArray($model->validation_rules ?? []),
            additionalSettings: $model->additional_settings ?? [],
            conditionalLogic: $conditional,
            order: (int) $model->order,
        );
    }
}
