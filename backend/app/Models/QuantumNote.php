<?php

namespace App\Models;

use Database\Factories\QuantumNoteFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuantumNote extends Model
{
    /** @use HasFactory<QuantumNoteFactory> */
    use HasFactory;

    protected $fillable = [
        'quantum_topic_id',
        'author_name',
        'content',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(QuantumTopic::class, 'quantum_topic_id');
    }
}
