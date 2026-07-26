<?php

use Illuminate\Support\Facades\Route;
use Modules\AppSetup\Http\Controllers\AppSetupController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('appsetups', AppSetupController::class)->names('appsetup');
});
