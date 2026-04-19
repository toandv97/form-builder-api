<?php

namespace Application\Submission\Pipes;

use Closure;

class EvaluateConditionsPipe
{
    public function handle($cmd, Closure $next)
    {
        $schema = $cmd->formVersion->schema_snapshot;
        $hiddenFields = [];

        foreach ($schema['fields'] as $field) {
            $cond = $field['conditional_logic'] ?? null;
            if ($cond) {
                $inputVal = $cmd->rawData[$cond['dependsOn']] ?? null;

                // Kiểm tra điều kiện (ví dụ: equals)
                if (!$this->evaluate($inputVal, $cond['operator'], $cond['value'], $field)) {
                    $hiddenFields[] = $field['id'];
                }
            }
        }

        $cmd->hiddenFields = $hiddenFields;

        return $next($cmd);
    }

    private function evaluate($actual, $operator, $expected, $field): bool
    {
        return match ($operator) {
            'equals' => $actual == $expected,
            'not_equals' => $actual != $expected,
            'contains' => str_contains((string)$actual, (string)$expected),
            'empty' => !$actual && !is_numeric($actual),
            'not_empty' => $actual || is_numeric($actual),
            'less' => is_numeric($actual) && $actual < $expected,
            'greater' => is_numeric($actual) && $actual > $expected,
            default => true,
        };
    }
}
