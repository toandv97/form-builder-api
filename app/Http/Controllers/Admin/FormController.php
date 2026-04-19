<?php

namespace App\Http\Controllers\Admin;

use Application\Form\Commands\{CreateFormCommand, UpdateFormCommand, DeleteFormCommand};
use Application\Form\Handlers\{CreateFormHandler, UpdateFormHandler, DeleteFormHandler};

use Domain\Form\Repositories\FormRepositoryInterface;
use Illuminate\Http\{JsonResponse, Request};
use Illuminate\Routing\Controller;

use Infrastructure\Cache\FormCacheService;

class FormController extends Controller
{
    public function __construct(
        private readonly FormRepositoryInterface $formRepo,
        private readonly CreateFormHandler       $createHandler,
        private readonly UpdateFormHandler       $updateHandler,
        private readonly DeleteFormHandler       $deleteHandler,
        private readonly FormCacheService        $cache,
    ) {}

    // GET /api/forms
    public function index(Request $request): JsonResponse
    {
        $filters  = $request->only(['status']);
        $perPage  = (int) $request->get('per_page', 15);
        $paginated = $this->formRepo->findAll($filters, $perPage);

        return response()->json($paginated);
    }

    // POST /api/forms
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $form = $this->createHandler->handle(new CreateFormCommand(
            title: $data['title'],
            description: $data['description'] ?? null,
        ));

        return response()->json($form->toArray(), 201);
    }

    // GET /api/forms/{id}
    public function show(string $id): JsonResponse
    {
        $form = $this->cache->remember($id, fn() =>
            $this->formRepo->findByIdOrFail($id)
        );

        return response()->json($form->toArray($form));
    }

    // PUT /api/forms/{id}
    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:draft,active,archived',
        ]);

        $form = $this->updateHandler->handle(new UpdateFormCommand(
            formId: $id,
            title: $data['title'],
            description: $data['description'] ?? null,
            status: $data['status'] ?? null,
        ));

        return response()->json($form->toArray());
    }

    // DELETE /api/forms/{id}
    public function destroy(Request $request, string $id): JsonResponse
    {
        $this->deleteHandler->handle(new DeleteFormCommand(
            formId: $id
        ));

        return response()->json(['message' => 'Form deleted successfully.']);
    }

    
}
