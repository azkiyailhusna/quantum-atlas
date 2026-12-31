<?php

use App\Models\QuantumNote;
use App\Models\QuantumQuiz;
use App\Models\QuantumTopic;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('study notes can be created and deleted on a quantum topic', function () {
    $topic = QuantumTopic::factory()->create();

    $this->post(route('quantum-topics.notes.store', $topic), [
        'author_name' => 'Azkiya',
        'content' => 'Periksa ulang matriks Hadamard pada basis X.',
    ])->assertRedirect(route('quantum-topics.show', $topic));

    $note = QuantumNote::where('quantum_topic_id', $topic->getKey())->firstOrFail();
    expect($note->author_name)->toBe('Azkiya');

    $this->delete(route('quantum-topics.notes.destroy', [$topic, $note]))
        ->assertRedirect(route('quantum-topics.show', $topic));

    $this->assertDatabaseMissing('quantum_notes', ['id' => $note->getKey()]);
});

test('quizzes can be created, checked, and deleted on a quantum topic', function () {
    $topic = QuantumTopic::factory()->create();

    $this->post(route('quantum-topics.quizzes.store', $topic), [
        'question' => 'Gerbang mana yang menghasilkan superposisi seimbang dari |0⟩?',
        'options' => ['Pauli-X', 'Hadamard', 'Pauli-Z', 'SWAP'],
        'correct_index' => 1,
        'explanation' => 'Gerbang Hadamard memetakan |0⟩ ke (|0⟩ + |1⟩)/√2.',
    ])->assertRedirect(route('quantum-topics.show', $topic));

    $quiz = QuantumQuiz::where('quantum_topic_id', $topic->getKey())->firstOrFail();

    $this->post(route('quantum-topics.quizzes.check', [$topic, $quiz]), [
        'selected_index' => 1,
    ])
        ->assertRedirect(route('quantum-topics.show', $topic))
        ->assertSessionHas('quiz_result.correct', true);

    $this->post(route('quantum-topics.quizzes.check', [$topic, $quiz]), [
        'selected_index' => 0,
    ])
        ->assertRedirect(route('quantum-topics.show', $topic))
        ->assertSessionHas('quiz_result.correct', false);

    $this->delete(route('quantum-topics.quizzes.destroy', [$topic, $quiz]))
        ->assertRedirect(route('quantum-topics.show', $topic));

    $this->assertDatabaseMissing('quantum_quizzes', ['id' => $quiz->getKey()]);
});
