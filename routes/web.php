<?php

use Illuminate\Support\Facades\Route;
use Kobalt\AuditsUi\Controllers\AuditController;
use Kobalt\AuditsUi\Controllers\AuditsController;
use Kobalt\AuditsUi\Controllers\AuditsModelController;

//Route::group(['middleware' => 'auth'], function () {
//});
Route::group(['prefix' => config('audits-ui.url')], function () {
    Route::get('/', [AuditsController::class, 'index'])->name('audits-ui.index');
    Route::get('/{model}', [AuditsModelController::class, 'index'])->name('audits-ui.model.index');
    Route::get('/{model}/{model_id}', [AuditsModelController::class, 'show'])->name('audits-ui.model.show');
    Route::get('/{model}/{model_id}/audits/{audit_id}', [AuditController::class, 'show'])->name('audits-ui.model.audit.show');
});

