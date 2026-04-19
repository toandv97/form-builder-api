<?php

namespace Application\Submission\Pipes;

use Domain\Field\FieldTypeRegistry;
use Closure;

class TransformDataPipe
{
    public function __construct(private FieldTypeRegistry $fieldRegistry) {}

    public function handle($cmd, Closure $next)
    {
        $schema = $cmd->formVersion->schema_snapshot;
        $transformed = [];

        foreach ($schema['fields'] as $field) {
            if (in_array($field['id'], $cmd->hiddenFields)) continue;

            $fieldInstance = $this->fieldRegistry->resolve($field['type']);
            $value = $cmd->rawData[$field['alias']] ?? null;

            // Transform dựa trên loại field (ví dụ: file upload trả về path)
            $transformed[$field['alias']] = $fieldInstance->transform($value, $field);
        }

        $cmd->transformedData = $transformed;

        return $next($cmd);
    }
}
