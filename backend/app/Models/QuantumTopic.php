<?php

namespace App\Models;

use Database\Factories\QuantumTopicFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuantumTopic extends Model
{
    /** @use HasFactory<QuantumTopicFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'difficulty',
        'summary',
        'prerequisites',
        'learning_outcomes',
        'description',
        'equation',
        'code_example',
        'estimated_minutes',
        'published',
        'is_bookmarked',
        'completion_count',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'is_bookmarked' => 'boolean',
            'estimated_minutes' => 'integer',
            'completion_count' => 'integer',
            'views_count' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function notes(): HasMany
    {
        return $this->hasMany(QuantumNote::class)->latest();
    }

    public function quizzes(): HasMany
    {
        return $this->hasMany(QuantumQuiz::class);
    }

    public function learningPaths(): BelongsToMany
    {
        return $this->belongsToMany(LearningPath::class)->withPivot('sort_order');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('published', true);
    }

    public function scopeBookmarked(Builder $query): Builder
    {
        return $query->where('is_bookmarked', true);
    }
}
