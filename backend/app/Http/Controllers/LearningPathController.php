<?php

namespace App\Http\Controllers;

use App\Models\LearningPath;
use Illuminate\View\View;

class LearningPathController extends Controller
{
    /**
     * Display all curated quantum learning paths.
     */
    public function index(): View
    {
        $paths = LearningPath::query()
            ->with(['topics' => fn ($query) => $query->published()])
            ->orderByDesc('is_featured')
            ->orderBy('title')
            ->get();

        return view('quantum.paths.index', compact('paths'));
    }

    /**
     * Display a specific learning path and its ordered topics.
     */
    public function show(LearningPath $learningPath): View
    {
        $learningPath->load(['topics' => fn ($query) => $query->published()]);

        return view('quantum.paths.show', compact('learningPath'));
    }
}
