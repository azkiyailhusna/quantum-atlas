<?php

namespace Database\Factories;

use App\Models\QuantumQuiz;
use App\Models\QuantumTopic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuantumQuiz>
 */
class QuantumQuizFactory extends Factory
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
            'question' => fake()->sentence().'?',
            'options' => [
                'Superposisi |0⟩ dan |1⟩',
                'Status biner klasik 0 atau 1',
                'Gerbang logika NAND',
                'Dekohorensi termal',
            ],
            'correct_index' => 0,
            'explanation' => fake()->sentence(),
        ];
    }
}
