<?php

namespace App\Http\Controllers;

use Domain\Form\Repositories\FormRepositoryInterface;
use Infrastructure\Cache\FormCacheService;
use Illuminate\Http\{JsonResponse, Request};
use Illuminate\Routing\Controller;


class PublicFormController extends Controller
{
    public function __construct(
        private readonly FormRepositoryInterface $formRepo,
        private readonly FormCacheService        $cache,
    ) {}

    // GET /api/forms/active
    public function listActive(): JsonResponse
    {
        $forms = $this->cache->rememberList(fn() => $this->formRepo->findAllActive());

        $data = array_map(fn($form) => [
            'id'          => $form->getId(),
            'title'       => $form->getTitle(),
            'description' => $form->getDescription(),
            'version'     => $form->getCurrentVersion()->getValue(),
        ], $forms);

        return response()->json(['data' => $data]);
    }

    // GET /api/forms/active/{id}
    public function showActive(string $id): JsonResponse
    {
        $form = $this->cache->remember($id, fn() =>
            $this->formRepo->findByIdOrFail($id)
        );

        if (!$form->isActive()) {
            return response()->json(['message' => 'Form not found or not active.'], 404);
        }

        return response()->json([
            'id'          => $form->getId(),
            'title'       => $form->getTitle(),
            'description' => $form->getDescription(),
            'version'     => $form->getCurrentVersion()->getValue(),
            'schema'      => $form->buildSchemaSnapshot(),
            'fields'      => array_values(array_map(
                fn($f) => $f->toArray(),
                $form->getFields()
            )),
        ]);
    }
}


