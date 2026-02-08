<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\ExerciseFormat;
use App\Enums\ExerciseLanguage;
use App\Enums\ExerciseSubject;
use App\Models\Exercise;
use Inertia\Inertia;
use Inertia\Response;
use Native\Mobile\Facades\System;

final class ExerciseController extends Controller
{
    public function index(string $language, string $format, string $subject): Response
    {
        $isMobile = System::isMobile();

        return Inertia::render('Exercises/Index', [
            'language' => $language,
            'format' => $format,
            'subject' => $subject,
            'exercises' => $isMobile ? null : Exercise::query()->latest('available_at')->get(),
            'apiEndpoint' => $isMobile ? '/api/v1/exercises' : null,
        ]);
    }

    public function show(string $language, string $format, string $subject, int $exerciseId): Response
    {
        return Inertia::render('Exercises/Show', [
            'language' => $language,
            'format' => $format,
            'subject' => $subject,
            'exerciseId' => $exerciseId,
            'exercise' => Exercise::query()
                ->where('language', ExerciseLanguage::fromSlug($language))
                ->where('format', ExerciseFormat::fromSlug($format))
                ->where('subject', ExerciseSubject::fromSlug($subject))
                ->where('id', $exerciseId)
                ->first(),
        ]);
    }
}
