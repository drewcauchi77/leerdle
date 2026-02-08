<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ExerciseFormat;
use App\Enums\ExerciseLanguage;
use App\Enums\ExerciseLevel;
use App\Enums\ExerciseSubject;
use Carbon\CarbonInterface;
use Database\Factories\ExerciseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read int $id
 * @property-read string $title
 * @property-read string $description
 * @property-read CarbonInterface $available_at
 * @property-read ExerciseFormat $format
 * @property-read ExerciseLanguage $language
 * @property-read ExerciseSubject $subject
 * @property-read ExerciseLevel $level
 * @property-read CarbonInterface $created_at
 * @property-read CarbonInterface $updated_at
 * @property-read bool $is_available
 */
final class Exercise extends Model
{
    /** @use HasFactory<ExerciseFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $appends = [
        'is_available',
        'format',
        'language',
        'subject',
        'level',
    ];

    /**
     * @return HasMany<Question, $this>
     */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    protected function getFormatAttribute(): string
    {
        /** @var int $value */
        $value = $this->attributes['format'];

        return ExerciseFormat::from($value)->name;
    }

    protected function getLanguageAttribute(): string
    {
        /** @var int $value */
        $value = $this->attributes['language'];

        return ExerciseLanguage::from($value)->name;
    }

    protected function getSubjectAttribute(): string
    {
        /** @var int $value */
        $value = $this->attributes['subject'];

        return ExerciseSubject::from($value)->name;
    }

    protected function getLevelAttribute(): string
    {
        /** @var int $value */
        $value = $this->attributes['level'];

        return ExerciseLevel::from($value)->name;
    }

    protected function getIsAvailableAttribute(): bool
    {
        return $this->available_at->isSameDay(now());
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'title' => 'string',
            'description' => 'string',
            'available_at' => 'date:Y-m-d',
            'format' => 'string',
            'language' => 'string',
            'subject' => 'string',
            'level' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'is_available' => 'boolean',
        ];
    }
}
