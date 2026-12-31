<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuantumNoteRequest;
use App\Models\QuantumNote;
use App\Models\QuantumTopic;
use Illuminate\Http\RedirectResponse;

class QuantumNoteController extends Controller
{
    /**
     * Store a new study note on a quantum topic.
     */
    public function store(StoreQuantumNoteRequest $request, QuantumTopic $quantumTopic): RedirectResponse
    {
        $quantumTopic->notes()->create($request->validated());

        return redirect()
            ->route('quantum-topics.show', $quantumTopic)
            ->with('success', 'Catatan belajar berhasil ditambahkan.');
    }

    /**
     * Remove a study note from a quantum topic.
     */
    public function destroy(QuantumTopic $quantumTopic, QuantumNote $note): RedirectResponse
    {
        abort_unless($note->quantum_topic_id === $quantumTopic->getKey(), 404);

        $note->delete();

        return redirect()
            ->route('quantum-topics.show', $quantumTopic)
            ->with('success', 'Catatan belajar berhasil dihapus.');
    }
}
