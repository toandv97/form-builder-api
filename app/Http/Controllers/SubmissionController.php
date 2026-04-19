<?php

namespace App\Http\Controllers;

use Illuminate\Http\{JsonResponse, Request};
use Illuminate\Routing\Controller;

use Application\Submission\Commands\SubmitFormCommand;
use Application\Submission\Handlers\SubmitFormHandler;

use \Domain\Submission\Repositories\SubmissionRepositoryInterface;
use Domain\Form\Repositories\FormRepositoryInterface;

use \Domain\Submission\Exceptions\SubmissionException;

class SubmissionController extends Controller
{
    public function __construct(
        private readonly SubmitFormHandler $submitHandler,
        private readonly SubmissionRepositoryInterface $submissionRepo,
        private FormRepositoryInterface $formRepo,
    ) {}

    // POST /api/forms/{id}/submit
    public function submit(Request $request, string $formId): JsonResponse
    {
        $formVersion = $this->formRepo->getActiveVersion($formId);

        $submitCommand = new SubmitFormCommand($formVersion, $request->input('data', []));
        try {
            $submission = $this->submitHandler->handle($submitCommand);

            return response()->json([
                'message'        => 'Submission received and queued for processing.',
                'submission_id'  => $submission->getId(),
                'status'         => $submission->getStatus()->getValue(),
                'form_version' => $submission->getFormVersion(),
            ], 202);

        } catch (SubmissionException $e) {
            return response()->json([
                'message' => 'Validation failed.',
                'errors'  => $e->getErrors(),
            ], 422);
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 400);
        }
    }

    // GET /api/submissions
    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['form_id']);
        $perPage = (int) $request->get('per_page', 15);

        return response()->json($this->submissionRepo->findAll($filters, $perPage));
    }

    // GET /api/submissions/{id}
    public function show(string $id): JsonResponse
    {
        $submission = $this->submissionRepo->findByIdOrFail($id);

        return response()->json([
            'id'              => $submission->getId(),
            'form_id'         => $submission->getFormId(),
            'form_version'  => $submission->getFormVersion(),
            'form_snapshot' => $submission->getFormSnapshot(),
            'raw_data'        => $submission->getRawData(),
            'processed_data'  => $submission->getProcessedData(),
            'status'          => $submission->getStatus()->getValue(),
        ]);
    }
}
