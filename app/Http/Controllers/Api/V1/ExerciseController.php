<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\ExerciseResource;
use App\Models\Exercise;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class ExerciseController
{
    public function index(): AnonymousResourceCollection
    {
        return ExerciseResource::collection(
            Exercise::query()->latest('available_at')->get()
        );
    }
}
