<?php

namespace Application\Form\Handlers;

use Application\Form\Commands\AddFieldCommand;
use Domain\Form\Entities\Field;
use Domain\Form\Repositories\FormRepositoryInterface;
use Domain\Form\ValueObjects\{FieldType, ValidationRules, ConditionalLogic};

use Application\Common\Audit\AuditLogService;
use Infrastructure\Cache\FormCacheService;

class AddFieldHandler
{
    public function __construct(
        private readonly FormRepositoryInterface $repo,
        private readonly AuditLogService $audit,
        private readonly FormCacheService $cache,
    ) {}

    public function handle(AddFieldCommand $cmd): Field
    {
        $form = $this->repo->findByIdOrFail($cmd->formId);

        $field = Field::create(
            id: null,
            label: $cmd->label,
            alias: $cmd->alias,
            placeholder: $cmd->placeholder,
            type: FieldType::fromString($cmd->type),
            required: $cmd->required,
            defaultValue: $cmd->defaultValue,
            validationRules: ValidationRules::fromArray($cmd->validationRules),
            additionalSettings: $cmd->additionalSettings,
            conditionalLogic: $cmd->conditionalLogic
                ? ConditionalLogic::fromArray($cmd->conditionalLogic)
                : null,
            order: $cmd->order,
        );

        $this->repo->saveField($cmd->formId, $field);

        $form->addField($field);

        $this->repo->save($form);
        $this->cache->invalidate($cmd->formId);
        $this->audit->record('field.added', 'field', $field->getId(), [], ['form_id' => $cmd->formId]);

        return $field;
    }
}

?>
