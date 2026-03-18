<?php

use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ActivityController;

Route::resource('subjects', SubjectController::class);
Route::resource('subjects.activities', ActivityController::class)->shallow();