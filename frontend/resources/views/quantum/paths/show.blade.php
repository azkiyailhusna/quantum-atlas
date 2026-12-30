@extends('quantum.layout')

@section('title', $learningPath->title)

@section('content')
<div class="container py-4 py-lg-5">
    <a href="{{ route('learning-paths.index') }}" class="text-decoration-none small text-secondary"><i class="bi bi-arrow-left me-1"></i>Semua jalur belajar</a>

    <div class="card-clean p-4 p-lg-5 mt-2 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="badge-level level-{{ strtolower($learningPath->level) }}">{{ $learningPath->level }}</span>
            <span class="small text-secondary">
                <i class="bi bi-collection me-1"></i>{{ $learningPath->topics->count() }} materi
                <span class="mx-1">·</span>
                <i class="bi bi-clock me-1"></i>{{ $learningPath->totalMinutes() }} menit total
            </span>
        </div>
        <h1 class="fw-bold mb-2" style="letter-spacing:-.04em">{{ $learningPath->title }}</h1>
        <p class="text-secondary mb-0">{{ $learningPath->description }}</p>
    </div>

    <div class="d-grid gap-3">
        @forelse($learningPath->topics as $topic)
            <article class="card-clean p-4 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-start gap-3">
                    <div class="brand-mark flex-shrink-0">{{ $loop->iteration }}</div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-light text-secondary border">{{ $topic->category }}</span>
                            <span class="badge-level level-{{ strtolower($topic->difficulty) }}">{{ $topic->difficulty }}</span>
                        </div>
                        <h2 class="h5 fw-bold mb-1">{{ $topic->title }}</h2>
                        <p class="text-secondary small mb-0">{{ $topic->summary }}</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3 flex-shrink-0">
                    <span class="small text-secondary text-nowrap"><i class="bi bi-clock me-1"></i>{{ $topic->estimated_minutes }} mnt</span>
                    <a href="{{ route('quantum-topics.show', $topic) }}" class="btn btn-primary-custom btn-sm text-nowrap">
                        Pelajari <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </article>
        @empty
            <div class="card-clean p-4 text-center text-secondary">Belum ada materi pada jalur belajar ini.</div>
        @endforelse
    </div>
</div>
@endsection
