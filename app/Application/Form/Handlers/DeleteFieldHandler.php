<?php

namespace Application\Form\Handlers;

use Application\Form\Commands\DeleteFieldCommand;
use Domain\Form\Repositories\FormRepositoryInterface;
use Application\Common\Audit\AuditLogService;
use Infrastructure\Cache\FormCacheService;

class DeleteFieldHandler
{
    public function __construct(
        private readonly FormRepositoryInterface $repo,
        private readonly AuditLogService $audit,
        private readonly FormCacheService $cache,
    ) {}

    public function handle(DeleteFieldCommand $cmd): void
    {
        $formId  = $cmd->formId;
        $fieldId = $cmd->fieldId;
        $form    = $this->repo->findByIdOrFail($formId);
        $form->removeField($cmd->fieldId);
        $this->repo->save($form);
        $this->repo->deleteField($formId, $fieldId);
        $this->cache->invalidate($cmd->formId);
        $this->audit->record('field.deleted', 'field', $cmd->fieldId, ['form_id' => $cmd->formId]);
    }
}

?>
