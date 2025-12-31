<?php

use App\Http\Controllers\Web\FormBuilderController;
use App\Http\Controllers\Web\WebAuthController;
use App\Http\Controllers\Web\FormSubmissionWebController;

Route::get('/login', [WebAuthController::class,'showLogin'])->name('login');
Route::post('/login', [WebAuthController::class,'login']);
Route::post('/logout', [WebAuthController::class,'logout'])->middleware('auth');

Route::middleware(['auth'])->group(function () {

    Route::get('/forms/{id}', [FormBuilderController::class,'show'])
        ->middleware('permission:view_forms');

    Route::get('/admin/forms', function () {
        return view('admin.forms-list', [
            'forms' => \App\Models\FormTemplate::all()
        ]);
    })->middleware('permission:view_forms');

    Route::get('/admin/forms/create', [FormBuilderController::class,'create'])
        ->middleware('permission:create_forms');

    Route::post('/admin/forms', [FormBuilderController::class,'store'])
        ->middleware('permission:create_forms');

    Route::get('/admin/forms/{id}/export', [FormSubmissionWebController::class,'export'])
        ->middleware('permission:export_forms');

    Route::get('/admin/forms/{id}/import', [FormSubmissionWebController::class,'showImport'])
        ->middleware('permission:import_forms');

    Route::post('/admin/forms/{id}/import', [FormSubmissionWebController::class,'import'])
        ->middleware('permission:import_forms');

    Route::get('/admin/forms/{id}/template', [FormSubmissionWebController::class,'downloadTemplate'])
    ->middleware('permission:import_forms');

});
