<?php

namespace App\Models;

use Database\Factories\LearningPathFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class LearningPath extends Model
{
    /** @use HasFactory<LearningPathFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'level',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function topics(): BelongsToMany
    {
        return $this->belongsToMany(QuantumTopic::class)
            ->withPivot('sort_order')
            ->orderByPivot('sort_order');
    }

    public function totalMinutes(): int
    {
        return (int) $this->topics->sum('estimated_minutes');
    }
}
