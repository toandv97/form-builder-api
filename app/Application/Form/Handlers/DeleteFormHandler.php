<?php

namespace Application\Form\Handlers;

use Application\Form\Commands\DeleteFormCommand;
use Domain\Form\Repositories\FormRepositoryInterface;
use Application\Common\Audit\AuditLogService;
use Infrastructure\Cache\FormCacheService;

class DeleteFormHandler
{
    public function __construct(
        private readonly FormRepositoryInterface $repo,
        private readonly AuditLogService $audit,
        private readonly FormCacheService $cache,
    ) {}

    public function handle(DeleteFormCommand $cmd): void
    {
        $form = $this->repo->findByIdOrFail($cmd->formId);

        $form->markAsDeleted();
        $this->repo->delete($form);
        $this->cache->invalidate($cmd->formId);
        $this->audit->record('form.deleted', 'form', $cmd->formId);
    }
}

?>
