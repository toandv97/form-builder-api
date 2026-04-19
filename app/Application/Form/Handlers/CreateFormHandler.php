<?php

namespace Application\Form\Handlers;

use Application\Form\Commands\CreateFormCommand;
use Domain\Form\Entities\Form;
use Domain\Form\Repositories\FormRepositoryInterface;
use Application\Common\Audit\AuditLogService;

class CreateFormHandler
{
    public function __construct(
        private readonly FormRepositoryInterface $repo,
        private readonly AuditLogService $audit,
    ) {}

    public function handle(CreateFormCommand $cmd): Form
    {
        $form = Form::create(
            id: $cmd->id ?? null,
            title: $cmd->title,
            description: $cmd->description,
        );
        $this->repo->save($form);

        $this->audit->record('form.created', 'form', $form->getId());

        return $form;
    }
}
