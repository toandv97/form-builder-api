<?php

namespace Application\Form\Handlers;

use Application\Form\Commands\UpdateFieldCommand;
use Domain\Form\Entities\Field;

use Domain\Form\Repositories\FormRepositoryInterface;
use Domain\Form\ValueObjects\{ValidationRules, ConditionalLogic};

use Application\Common\Audit\AuditLogService;

use Infrastructure\Cache\FormCacheService;

class UpdateFieldHandler
{
    public function __construct(
        private readonly FormRepositoryInterface $repo,
        private readonly AuditLogService $audit,
        private readonly FormCacheService $cache,
    ) {}

    public function handle(UpdateFieldCommand $cmd): Field
    {
        $formId  = $cmd->formId;
        $fieldId = $cmd->fieldId;
        $form    = $this->repo->findByIdOrFail($formId);
        $field   = $this->repo->findFieldById($formId, $fieldId);

        if (!$field) throw new \RuntimeException("Field not found.");

        $field->update(
            label: $cmd->label,
            alias: $cmd->alias,
            placeholder: $cmd->placeholder,
            required: $cmd->required,
            defaultValue: $cmd->defaultValue,
            validationRules: ValidationRules::fromArray($cmd->validationRules),
            additionalSettings: $cmd->additionalSettings,
            conditionalLogic: $cmd->conditionalLogic
                ? ConditionalLogic::fromArray($cmd->conditionalLogic)
                : null,
            order: $cmd->order,
        );

        $form->bumpSchemaVersion();
        $this->repo->save($form);
        $this->repo->saveField($formId, $field);
        $this->cache->invalidate($cmd->formId);
        $this->audit->record('field.updated', 'field', $cmd->fieldId, [], ['form_id' => $cmd->formId]);

        return $field;
    }
}

?>
