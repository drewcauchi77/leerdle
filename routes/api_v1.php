<?php

declare(strict_types=1);

use App\Http\Controllers\Api\V1\ExerciseController;
use Illuminate\Support\Facades\Route;

Route::get('/exercises', [ExerciseController::class, 'index'])->name('api.exercises.index');
