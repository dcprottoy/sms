<?php

use Illuminate\Support\Facades\Route;
use Modules\AppSetup\Http\Controllers\AppSetupController;


// Route::middleware(['auth', 'verified'])->group(function () {
//     Route::resource('appsetups', AppSetupController::class)->names('appsetup');

// });
Route::resource('appsetups', AppSetupController::class)->names('appsetup');