<?php

namespace Database\Factories;

use App\Models\QuantumNote;
use App\Models\QuantumTopic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuantumNote>
 */
class QuantumNoteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'quantum_topic_id' => QuantumTopic::factory(),
            'author_name' => fake()->name(),
            'content' => fake()->paragraph(),
        ];
    }
}
