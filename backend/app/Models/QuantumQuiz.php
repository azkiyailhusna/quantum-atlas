<?php

namespace App\Models;

use Database\Factories\QuantumQuizFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuantumQuiz extends Model
{
    /** @use HasFactory<QuantumQuizFactory> */
    use HasFactory;

    protected $fillable = [
        'quantum_topic_id',
        'question',
        'options',
        'correct_index',
        'explanation',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
            'correct_index' => 'integer',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(QuantumTopic::class, 'quantum_topic_id');
    }

    public function isCorrectOption(int $selectedIndex): bool
    {
        return $this->correct_index === $selectedIndex;
    }
}
