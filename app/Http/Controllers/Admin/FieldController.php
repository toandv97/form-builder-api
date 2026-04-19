<?php

namespace App\Http\Controllers\Admin;

use Application\Form\Commands\{
    AddFieldCommand, UpdateFieldCommand, DeleteFieldCommand
};
use Application\Form\Handlers\{
    AddFieldHandler, UpdateFieldHandler, DeleteFieldHandler
};

use Illuminate\Http\{JsonResponse, Request};
use Illuminate\Routing\Controller;

class FieldController extends Controller
{
    public function __construct(
        private readonly AddFieldHandler    $addHandler,
        private readonly UpdateFieldHandler $updateHandler,
        private readonly DeleteFieldHandler $deleteHandler,
    ) {}

    // POST /api/forms/{id}/fields
    public function store(Request $request, string $formId): JsonResponse
    {
        $data = $request->validate([
            'label'                  => 'required|string|max:255',
            'alias'                  => 'required|string|max:255',
            'placeholder'            => 'string|max:255',
            'type'                   => 'required|in:text,number,date,select,checkbox,textarea,file',
            'required'               => 'boolean',
            'default_value'          => 'nullable',
            'validation_rules'       => 'array',
            'additional_settings'    => 'nullable|array',
            'additional_settings.options'    => 'required_with:additional_settings|array',
            'conditional_logic'      => 'nullable|array',
            'conditional_logic.dependsOn' => 'required_with:conditional_logic|string',
            'conditional_logic.operator'  => 'required_with:conditional_logic|in:equals,not_equals,contains,greater_than,less_than,is_empty,is_not_empty',
            'order'                  => 'integer|min:0',
        ]);

        $field = $this->addHandler->handle(new AddFieldCommand(
            formId: $formId,
            label: $data['label'],
            alias: $data['alias'],
            placeholder: $data['placeholder'],
            type: $data['type'],
            required: (bool) ($data['required'] ?? false),
            defaultValue: $data['default_value'] ?? null,
            validationRules: $data['validation_rules'] ?? [],
            additionalSettings: $data['additional_settings'] ?? [],
            conditionalLogic: $data['conditional_logic'] ?? null,
            order: (int) ($data['order'] ?? 0),
        ));

        return response()->json($field->toArray(), 201);
    }

    // PUT /api/forms/{id}/fields/{fieldId}
    public function update(Request $request, string $formId, string $fieldId): JsonResponse
    {
        $data = $request->validate([
            'label'                  => 'required|string|max:255',
            'alias'                  => 'required|string|max:255',
            'placeholder'            => 'string|max:255',
            'type'                   => 'required|in:text,number,date,select,checkbox,textarea,file',
            'required'               => 'boolean',
            'default_value'          => 'nullable',
            'validation_rules'       => 'array',
            'additional_settings'    => 'nullable|array',
            'additional_settings.options'    => 'required_with:additional_settings|array',
            'conditional_logic'      => 'nullable|array',
            'conditional_logic.dependsOn' => 'required_with:conditional_logic|string',
            'conditional_logic.operator'  => 'required_with:conditional_logic|in:equals,not_equals,contains,greater_than,less_than,is_empty,is_not_empty',
            'order'                  => 'integer|min:0',
        ]);

        $field = $this->updateHandler->handle(new UpdateFieldCommand(
            fieldId: $fieldId,
            formId: $formId,
            label: $data['label'],
            alias: $data['alias'],
            placeholder: $data['placeholder'],
            type: $data['type'],
            required: (bool) ($data['required'] ?? false),
            defaultValue: $data['default_value'] ?? null,
            validationRules: $data['validation_rules'] ?? [],
            additionalSettings: $data['additional_settings'] ?? [],
            conditionalLogic: $data['conditional_logic'] ?? null,
            order: (int) ($data['order'] ?? 0),
        ));

        return response()->json($field->toArray());
    }

    // DELETE /api/forms/{id}/fields/{fieldId}
    public function destroy(Request $request, string $formId, string $fieldId): JsonResponse
    {
        $this->deleteHandler->handle(new DeleteFieldCommand(
            formId: $formId,
            fieldId: $fieldId,
        ));
        
        return response()->json(['message' => 'Field deleted.']);
    }
}
