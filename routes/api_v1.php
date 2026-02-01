<?php

declare(strict_types=1);
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/exercises', [\App\Http\Controllers\Api\V1\ExerciseController::class, 'index'])->name('api.exercises.index');
