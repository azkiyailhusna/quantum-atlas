<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuantumTopicRequest;
use App\Http\Requests\UpdateQuantumTopicRequest;
use App\Models\QuantumTopic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuantumTopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $sort = $request->string('sort')->toString();

        $topics = QuantumTopic::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim();
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('prerequisites', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('difficulty'), fn ($query) => $query->where('difficulty', $request->difficulty))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->when($request->boolean('bookmarked'), fn ($query) => $query->bookmarked())
            ->when($sort === 'popular', fn ($query) => $query->orderByDesc('views_count')->orderByDesc('completion_count'))
            ->when($sort === 'shortest', fn ($query) => $query->orderBy('estimated_minutes'))
            ->when(! in_array($sort, ['popular', 'shortest'], true), fn ($query) => $query->latest())
            ->paginate(9)
            ->withQueryString();

        $stats = [
            'total' => QuantumTopic::count(),
            'published' => QuantumTopic::published()->count(),
            'minutes' => QuantumTopic::published()->sum('estimated_minutes'),
            'advanced' => QuantumTopic::whereIn('difficulty', ['Lanjutan', 'Ahli'])->count(),
            'bookmarked' => QuantumTopic::bookmarked()->count(),
        ];

        return view('quantum.index', compact('topics', 'stats'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('quantum.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreQuantumTopicRequest $request): RedirectResponse
    {
        $topic = QuantumTopic::create([
            ...$request->validated(),
            'published' => $request->boolean('published'),
        ]);

        return redirect()
            ->route('quantum-topics.show', $topic)
            ->with('success', 'Materi quantum berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(QuantumTopic $quantumTopic): View
    {
        $quantumTopic->increment('views_count');
        $quantumTopic->load(['notes', 'quizzes', 'learningPaths']);

        $related = QuantumTopic::query()
            ->published()
            ->whereKeyNot($quantumTopic->getKey())
            ->where(function ($query) use ($quantumTopic): void {
                $query->where('category', $quantumTopic->category)
                    ->orWhere('difficulty', $quantumTopic->difficulty);
            })
            ->limit(3)
            ->get();

        return view('quantum.show', compact('quantumTopic', 'related'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(QuantumTopic $quantumTopic): View
    {
        return view('quantum.edit', compact('quantumTopic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateQuantumTopicRequest $request, QuantumTopic $quantumTopic): RedirectResponse
    {
        $quantumTopic->update([
            ...$request->validated(),
            'published' => $request->boolean('published'),
        ]);

        return redirect()
            ->route('quantum-topics.show', $quantumTopic)
            ->with('success', 'Materi quantum berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(QuantumTopic $quantumTopic): RedirectResponse
    {
        $quantumTopic->delete();

        return redirect()
            ->route('quantum-topics.index')
            ->with('success', 'Materi quantum berhasil dihapus.');
    }

    /**
     * Toggle the bookmark flag for a topic.
     */
    public function toggleBookmark(QuantumTopic $quantumTopic): RedirectResponse
    {
        $quantumTopic->update([
            'is_bookmarked' => ! $quantumTopic->is_bookmarked,
        ]);

        $message = $quantumTopic->is_bookmarked
            ? 'Materi ditambahkan ke daftar simpan.'
            : 'Materi dihapus dari daftar simpan.';

        return back()->with('success', $message);
    }

    /**
     * Record a topic completion.
     */
    public function markCompleted(QuantumTopic $quantumTopic): RedirectResponse
    {
        $quantumTopic->increment('completion_count');

        return back()->with('success', 'Progres belajar tercatat. Selamat telah menyelesaikan materi ini!');
    }
}
