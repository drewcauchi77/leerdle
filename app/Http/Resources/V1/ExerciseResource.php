<?php

declare(strict_types=1);

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class ExerciseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'exercises',
            'id' => $this->id,
            'attributes' => [
                'title' => $this->title,
                'description' => $this->description,
                'format' => $this->format->name,
                'language' => $this->language->name,
                'subject' => $this->subject->name,
                'level' => $this->level->name,
                'availableAt' => $this->available_at,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
        ];
    }
}
