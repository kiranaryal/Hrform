<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormTemplateController;
use App\Http\Controllers\FormSubmissionController;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class,'login']);

Route::middleware('auth:api')->group(function () {

    Route::get('/me', [AuthController::class,'me']);
    Route::post('/logout', [AuthController::class,'logout']);

    Route::get('/forms', [FormTemplateController::class,'index']);
    Route::get('/forms/{id}', [FormTemplateController::class,'show']);

    Route::post('/forms', [FormTemplateController::class,'store'])
        ->middleware('permission:create_forms');

    Route::post('/forms/{id}/submit', [FormSubmissionController::class,'store'])
        ->middleware('permission:submit_forms');

    Route::get('/forms/{id}/export', [FormSubmissionController::class,'export'])
        ->middleware('permission:export_forms');

    Route::post('/forms/{id}/import', [FormSubmissionController::class,'import'])
        ->middleware('permission:import_forms');
});
