<?php

namespace App\Models;

use Database\Factories\QuantumTopicFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'description',
        'equation',
        'code_example',
        'estimated_minutes',
        'published',
    ];

    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'estimated_minutes' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
