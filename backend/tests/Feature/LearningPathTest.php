<?php

use App\Models\LearningPath;
use App\Models\QuantumQuiz;
use App\Models\QuantumTopic;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('learning paths index and detail pages render ordered published topics', function () {
    $path = LearningPath::factory()->create([
        'title' => 'Jalur Dasar Kuantum',
        'slug' => 'jalur-dasar-kuantum',
        'level' => 'Dasar',
    ]);

    $firstTopic = QuantumTopic::factory()->create([
        'title' => 'Pengenalan Qubit',
        'estimated_minutes' => 20,
        'published' => true,
    ]);
    $secondTopic = QuantumTopic::factory()->create([
        'title' => 'Gerbang Pauli',
        'estimated_minutes' => 25,
        'published' => true,
    ]);

    $path->topics()->attach([
        $firstTopic->getKey() => ['sort_order' => 1],
        $secondTopic->getKey() => ['sort_order' => 2],
    ]);

    $this->get(route('learning-paths.index'))
        ->assertOk()
        ->assertSee('Jalur Dasar Kuantum')
        ->assertSee('45 mnt');

    $this->get(route('learning-paths.show', $path))
        ->assertOk()
        ->assertSeeInOrder(['Pengenalan Qubit', 'Gerbang Pauli']);
});

test('quantum topic json api and single topic export return structured data', function () {
    $topic = QuantumTopic::factory()->create([
        'title' => 'Quantum Teleportation',
        'slug' => 'quantum-teleportation',
        'category' => 'Algorithm',
        'published' => true,
    ]);

    QuantumQuiz::factory()->create([
        'quantum_topic_id' => $topic->getKey(),
        'question' => 'Berapa bit klasik yang dikirim pada protokol teleportasi kuantum?',
    ]);

    $this->getJson(route('api.quantum-topics.index', ['category' => 'Algorithm']))
        ->assertOk()
        ->assertJsonPath('count', 1)
        ->assertJsonPath('data.0.slug', 'quantum-teleportation');

    $this->get(route('quantum-topics.export', $topic))
        ->assertOk()
        ->assertHeader('Content-Disposition', 'attachment; filename="quantum-teleportation.json"')
        ->assertJsonPath('slug', 'quantum-teleportation')
        ->assertJsonCount(1, 'quizzes');
});
