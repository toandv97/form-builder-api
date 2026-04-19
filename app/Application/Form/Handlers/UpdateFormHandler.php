<?php

namespace Application\Form\Handlers;

use Application\Form\Commands\UpdateFormCommand;
use Domain\Form\Entities\Form;
use Domain\Form\Repositories\FormRepositoryInterface;
use Application\Common\Audit\AuditLogService;

use Infrastructure\Cache\FormCacheService;

use Domain\Form\ValueObjects\FormStatus;

class UpdateFormHandler
{
    public function __construct(
        private readonly FormRepositoryInterface $repo,
        private readonly AuditLogService $audit,
        private readonly FormCacheService $cache,
    ) {}

    public function handle(UpdateFormCommand $cmd): Form
    {
        $form = $this->repo->findByIdOrFail($cmd->formId);
        $before = ['title' => $form->getTitle(), 'status' => $form->getStatus()->getValue(), 'description' => $form->getDescription()];

        $form->update($cmd->title, $cmd->description, $cmd->status ? FormStatus::fromString($cmd->status) : null);

        $this->repo->save($form);
        $this->cache->invalidate($cmd->formId);

        $after = ['title' => $form->getTitle(), 'status' => $form->getStatus()->getValue(), 'description' => $form->getDescription()];
        $this->audit->record('form.updated', 'form', $form->getId(), $before, $after);
        
        return $form;
    }
}

?>
