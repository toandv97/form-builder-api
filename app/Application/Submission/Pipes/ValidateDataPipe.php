<?php

namespace Application\Submission\Pipes;

use Domain\Field\FieldTypeRegistry;
use Illuminate\Support\Facades\Validator;
use Closure;

class ValidateDataPipe
{
    public function __construct(private FieldTypeRegistry $fieldRegistry) {}

    public function handle($cmd, Closure $next)
    {
        $schema = $cmd->formVersion->schema_snapshot;
        $rules = [];

        foreach ($schema['fields'] as $field) {
            // Nếu field bị ẩn do logic ở bước trước, không validate
            if (in_array($field['id'], $cmd->hiddenFields)) continue;

            // Strategy Pattern: Mỗi field type trả về tập luật validate riêng
            $fieldInstance = $this->fieldRegistry->resolve($field['type']);
            $rules["data." . $field['alias']] = $fieldInstance->getValidationRules($field);
        }

        $validator = Validator::make(['data' => $cmd->rawData], $rules);

        if ($validator->fails()) {
            throw new \Domain\Submission\Exceptions\SubmissionException(
                'Validation failed',
                $validator->errors()->toArray()
            );
        }

        return $next($cmd);
    }
}
