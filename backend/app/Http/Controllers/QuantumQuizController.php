<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuantumQuizRequest;
use App\Models\QuantumQuiz;
use App\Models\QuantumTopic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QuantumQuizController extends Controller
{
    /**
     * Store a new quiz question for a topic.
     */
    public function store(StoreQuantumQuizRequest $request, QuantumTopic $quantumTopic): RedirectResponse
    {
        $validated = $request->validated();

        $quantumTopic->quizzes()->create([
            'question' => $validated['question'],
            'options' => array_values($validated['options']),
            'correct_index' => (int) $validated['correct_index'],
            'explanation' => $validated['explanation'] ?? null,
        ]);

        return redirect()
            ->route('quantum-topics.show', $quantumTopic)
            ->with('success', 'Pertanyaan kuis berhasil ditambahkan.');
    }

    /**
     * Evaluate a submitted answer for a quiz question.
     */
    public function check(Request $request, QuantumTopic $quantumTopic, QuantumQuiz $quiz): RedirectResponse
    {
        abort_unless($quiz->quantum_topic_id === $quantumTopic->getKey(), 404);

        $validated = $request->validate([
            'selected_index' => ['required', 'integer', 'between:0,3'],
        ]);

        $selected = (int) $validated['selected_index'];
        $isCorrect = $quiz->isCorrectOption($selected);

        return redirect()
            ->route('quantum-topics.show', $quantumTopic)
            ->with('quiz_result', [
                'quiz_id' => $quiz->getKey(),
                'correct' => $isCorrect,
                'selected_index' => $selected,
                'explanation' => $quiz->explanation,
            ]);
    }

    /**
     * Delete a quiz question from a topic.
     */
    public function destroy(QuantumTopic $quantumTopic, QuantumQuiz $quiz): RedirectResponse
    {
        abort_unless($quiz->quantum_topic_id === $quantumTopic->getKey(), 404);

        $quiz->delete();

        return redirect()
            ->route('quantum-topics.show', $quantumTopic)
            ->with('success', 'Pertanyaan kuis berhasil dihapus.');
    }
}
