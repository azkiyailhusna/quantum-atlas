<?php

namespace App\Http\Controllers;

use App\Models\QuantumTopic;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class QuantumTopicExportController extends Controller
{
    /**
     * Return published quantum topics as structured JSON.
     */
    public function index(Request $request): JsonResponse
    {
        $topics = QuantumTopic::query()
            ->published()
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->when($request->filled('difficulty'), fn ($query) => $query->where('difficulty', $request->difficulty))
            ->select([
                'id',
                'title',
                'slug',
                'category',
                'difficulty',
                'summary',
                'estimated_minutes',
                'completion_count',
                'views_count',
            ])
            ->orderBy('title')
            ->get();

        return response()->json([
            'count' => $topics->count(),
            'data' => $topics,
        ]);
    }

    /**
     * Export a single topic with its quizzes as a downloadable JSON document.
     */
    public function show(QuantumTopic $quantumTopic): Response
    {
        $quantumTopic->load('quizzes');

        $payload = [
            'title' => $quantumTopic->title,
            'slug' => $quantumTopic->slug,
            'category' => $quantumTopic->category,
            'difficulty' => $quantumTopic->difficulty,
            'summary' => $quantumTopic->summary,
            'prerequisites' => $quantumTopic->prerequisites,
            'learning_outcomes' => $quantumTopic->learning_outcomes,
            'description' => $quantumTopic->description,
            'equation' => $quantumTopic->equation,
            'code_example' => $quantumTopic->code_example,
            'estimated_minutes' => $quantumTopic->estimated_minutes,
            'quizzes' => $quantumTopic->quizzes->map(fn ($quiz) => [
                'question' => $quiz->question,
                'options' => $quiz->options,
                'correct_index' => $quiz->correct_index,
                'explanation' => $quiz->explanation,
            ])->all(),
        ];

        $filename = $quantumTopic->slug.'.json';

        return response()->json($payload, 200, [
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
