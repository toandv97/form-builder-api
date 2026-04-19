<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    FormController,
    FieldController,
};
use App\Http\Controllers\{
    PublicFormController,
    SubmissionController,
};

use App\Http\Controllers\AuthController;


/*
|--------------------------------------------------------------------------
| API Routes - Dynamic Form Builder
|--------------------------------------------------------------------------
|
| Admin routes (prefix: /api/forms) - require auth:api middleware in production
| Public routes (prefix: /api/forms/active, /api/submissions)
|
*/

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// ---------------------------------------------------------------
// Admin: Form Management
// ---------------------------------------------------------------
Route::prefix('forms')->group(function () {
    // Public: Submit form
    Route::post('/{id}/submit', [SubmissionController::class, 'submit']);

    // Public: Active forms (declared BEFORE {id} to avoid conflict)
    Route::get('/active', [PublicFormController::class, 'listActive']);
    Route::get('/active/{id}', [PublicFormController::class, 'showActive']);
    
    // Admin CRUD
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/',        [FormController::class, 'index']);
        Route::post('/',       [FormController::class, 'store']);
        Route::get('/{id}',    [FormController::class, 'show']);
        Route::put('/{id}',    [FormController::class, 'update']);
        Route::delete('/{id}', [FormController::class, 'destroy']);
    
        // Admin: Field Management (nested under form)
        Route::post('/{id}/fields',              [FieldController::class, 'store']);
        Route::put('/{id}/fields/{fieldId}',     [FieldController::class, 'update']);
        Route::delete('/{id}/fields/{fieldId}',  [FieldController::class, 'destroy']);
    });
});


// ---------------------------------------------------------------
// Submissions
// ---------------------------------------------------------------
Route::prefix('submissions')->group(function () {
    Route::get('/',     [SubmissionController::class, 'index']);
    Route::get('/{id}', [SubmissionController::class, 'show']);
});
