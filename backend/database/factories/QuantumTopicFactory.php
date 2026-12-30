<?php

namespace Database\Factories;

use App\Models\QuantumTopic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QuantumTopic>
 */
class QuantumTopicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => str($title)->slug(),
            'category' => fake()->randomElement(['Fundamental', 'Algorithm', 'Hardware', 'Mathematics']),
            'difficulty' => fake()->randomElement(['Dasar', 'Menengah', 'Lanjutan', 'Ahli']),
            'summary' => fake()->sentence(12),
            'description' => fake()->paragraphs(3, true),
            'equation' => '|ψ⟩ = α|0⟩ + β|1⟩',
            'code_example' => "qc = QuantumCircuit(2)\nqc.h(0)\nqc.cx(0, 1)",
            'estimated_minutes' => fake()->numberBetween(10, 90),
            'published' => fake()->boolean(85),
        ];
    }
}
