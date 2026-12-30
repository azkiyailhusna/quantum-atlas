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
        $topics = QuantumTopic::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim();
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('summary', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('difficulty'), fn ($query) => $query->where('difficulty', $request->difficulty))
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->category))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $stats = [
            'total' => QuantumTopic::count(),
            'published' => QuantumTopic::where('published', true)->count(),
            'minutes' => QuantumTopic::where('published', true)->sum('estimated_minutes'),
            'advanced' => QuantumTopic::whereIn('difficulty', ['Lanjutan', 'Ahli'])->count(),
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
        $related = QuantumTopic::query()
            ->where('published', true)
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
}
