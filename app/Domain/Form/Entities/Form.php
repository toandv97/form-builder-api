<?php

namespace Domain\Form\Entities;

use Domain\Form\ValueObjects\FormStatus;
use Domain\Form\ValueObjects\SchemaVersion;
use Domain\Form\Events\FormCreated;
use Domain\Form\Events\FormUpdated;
use Domain\Form\Events\FormDeleted;
use Domain\Form\Exceptions\InvalidFormStatusTransitionException;

class Form
{
    private array $fields = [];
    private array $domainEvents = [];

    public function __construct(
        private ?int $id = null,
        private string $title,
        private ?string $description,
        private FormStatus $status,
        private SchemaVersion $currentVersion,
    ) {}

    public static function create(
        ?int $id,
        string $title,
        ?string $description,
    ): self {
        $form = new self(
            id: $id,
            title: $title,
            description: $description,
            status: FormStatus::active(),
            currentVersion: SchemaVersion::initial(),
        );

        return $form;
    }

    public function update(string $title, ?string $description, ?FormStatus $status): void
    {
        $this->title = $title;
        $this->description = $description;
        if ($status) {
            $this->status = $status;
        }

        $this->recordEvent(new FormUpdated($this->id, $title));
    }

    public function activate(): void
    {
        if (!$this->status->isDraft()) {
            throw new InvalidFormStatusTransitionException(
                "Only draft forms can be activated."
            );
        }
        $this->status = FormStatus::active();
    }

    public function archive(): void
    {
        if ($this->status->isArchived()) {
            throw new InvalidFormStatusTransitionException(
                "Form is already archived."
            );
        }
        $this->status = FormStatus::archived();
    }

    public function markAsDeleted(): void
    {
        $this->recordEvent(new FormDeleted($this->id));
    }

    public function bumpSchemaVersion(): void
    {
        $this->currentVersion = $this->currentVersion->next();
    }

    public function addField(Field $field): void
    {
        $this->fields[$field->getId()] = $field;
        $this->bumpSchemaVersion();
    }

    public function removeField(string $fieldId): void
    {
        unset($this->fields[$fieldId]);
        $this->bumpSchemaVersion();
    }

    public function setId(int $id): void
    {
        if (!$this->id !== null) {
            $this->id = $id;
        }
    }

    public function setFields(array $fields): void
    {
        $this->fields = $fields;
    }

    public function getId(): ?int { return $this->id; }
    public function getTitle(): string { return $this->title; }
    public function getDescription(): ?string { return $this->description; }
    public function getStatus(): FormStatus { return $this->status; }
    public function getCurrentVersion(): SchemaVersion { return $this->currentVersion; }
    public function getFields(): array { return $this->fields; }
    public function isActive(): bool { return $this->status->isActive(); }
    public function toArray(): array {
        return [
            'id'              => $this->getId(),
            'title'           => $this->getTitle(),
            'description'     => $this->getDescription(),
            'status'          => $this->getStatus()->getValue(),
            'current_version' => $this->getCurrentVersion()->getValue(),
            'fields'          => array_values(array_map(
                fn($f) => $f->toArray(),
                $this->getFields()
            )),
        ];
    }

    public function buildSchemaSnapshot(): array
    {
        return [
            'form_id' => $this->id,
            'version' => $this->currentVersion->getValue(),
            'title' => $this->title,
            'fields' => array_map(
                fn(Field $f) => $f->toArray(),
                array_values($this->fields)
            ),
        ];
    }

    private function recordEvent(object $event): void
    {
        $this->domainEvents[] = $event;
    }

    public function pullDomainEvents(): array
    {
        $events = $this->domainEvents;
        $this->domainEvents = [];

        return $events;
    }
}

