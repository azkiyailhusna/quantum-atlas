<?php

use App\Models\QuantumTopic;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('quantum library lists published topics and supports filters', function () {
    QuantumTopic::factory()->create([
        'title' => 'Quantum Teleportation',
        'category' => 'Algorithm',
        'difficulty' => 'Lanjutan',
    ]);

    $response = $this->get(route('quantum-topics.index', [
        'search' => 'Teleportation',
        'category' => 'Algorithm',
        'difficulty' => 'Lanjutan',
    ]));

    $response->assertOk();
    $response->assertSee('Quantum Teleportation');
});

test('a quantum topic can be created', function () {
    $response = $this->post(route('quantum-topics.store'), [
        'title' => 'Variational Quantum Eigensolver',
        'slug' => 'variational-quantum-eigensolver',
        'category' => 'Algorithm',
        'difficulty' => 'Ahli',
        'summary' => 'Hybrid circuit for approximating ground-state energies.',
        'description' => 'VQE combines a parametrized quantum circuit with a classical optimizer.',
        'equation' => 'min⟨ψ(θ)|H|ψ(θ)⟩',
        'code_example' => 'ansatz = TwoLocal(num_qubits=4, reps=2)',
        'estimated_minutes' => 90,
        'published' => 1,
    ]);

    $topic = QuantumTopic::where('slug', 'variational-quantum-eigensolver')->firstOrFail();

    $response->assertRedirect(route('quantum-topics.show', $topic));
    $this->assertDatabaseHas('quantum_topics', [
        'title' => 'Variational Quantum Eigensolver',
        'category' => 'Algorithm',
    ]);
});

test('a quantum topic can be updated and deleted', function () {
    $topic = QuantumTopic::factory()->create([
        'title' => 'Original Quantum Topic',
        'slug' => 'original-topic',
    ]);

    $this->put(route('quantum-topics.update', $topic), [
        'title' => 'Updated Quantum Topic',
        'slug' => 'original-topic',
        'category' => $topic->category,
        'difficulty' => $topic->difficulty,
        'summary' => 'An updated summary',
        'description' => 'An updated description',
        'equation' => null,
        'code_example' => null,
        'estimated_minutes' => 40,
        'published' => 1,
    ])->assertRedirect(route('quantum-topics.show', $topic));

    $this->assertDatabaseHas('quantum_topics', [
        'slug' => 'original-topic',
        'title' => 'Updated Quantum Topic',
    ]);

    $this->delete(route('quantum-topics.destroy', $topic))
        ->assertRedirect(route('quantum-topics.index'));

    $this->assertDatabaseMissing('quantum_topics', ['slug' => 'original-topic']);
});
