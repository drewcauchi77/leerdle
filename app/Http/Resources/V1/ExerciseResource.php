<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use App\Models\Exercise;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Exercise
 */
final class ExerciseResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'exercises',
            'id' => $this->id,
            'attributes' => [
                'availableAt' => $this->available_at->format('Y-m-d'),
                'createdAt' => $this->created_at,
                'description' => $this->description,
                'format' => $this->format,
                'isAvailable' => $this->is_available,
                'language' => $this->language,
                'level' => $this->level,
                'subject' => $this->subject,
                'title' => $this->title,
                'updatedAt' => $this->updated_at,
            ],
        ];
    }
}
