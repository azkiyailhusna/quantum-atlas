@extends('quantum.layout')

@section('title', 'Jalur Belajar Kuantum')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-column flex-lg-row align-lg-items-end justify-content-between gap-3 mb-4">
        <div>
            <div class="text-uppercase fw-bold text-secondary small mb-2" style="letter-spacing:.12em">Structured curriculum</div>
            <h1 class="fw-bold mb-2" style="font-size:clamp(1.8rem,4vw,2.8rem);letter-spacing:-.04em">Jalur Belajar Quantum</h1>
            <p class="text-secondary mb-0">Urutan materi terkurasi dari konsep qubit dasar hingga algoritma dan hardware.</p>
        </div>
        <a href="{{ route('quantum-topics.index') }}" class="btn btn-ghost text-nowrap">
            <i class="bi bi-grid me-1"></i> Semua materi
        </a>
    </div>

    <div class="row g-3">
        @forelse($paths as $path)
            <div class="col-md-6 col-xl-4">
                <article class="card-clean h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge-level level-{{ strtolower($path->level) }}">{{ $path->level }}</span>
                        @if($path->is_featured)
                            <span class="badge bg-light text-secondary border">Rekomendasi</span>
                        @endif
                    </div>
                    <h2 class="h5 fw-bold mb-2">{{ $path->title }}</h2>
                    <p class="text-secondary small flex-grow-1">{{ $path->description }}</p>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2">
                        <span class="small text-secondary">
                            <i class="bi bi-collection me-1"></i>{{ $path->topics->count() }} materi
                            <span class="mx-1">·</span>
                            <i class="bi bi-clock me-1"></i>{{ $path->totalMinutes() }} mnt
                        </span>
                        <a href="{{ route('learning-paths.show', $path) }}" class="text-decoration-none fw-bold" style="color:var(--navy)">
                            Mulai <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card-clean p-5 text-center">
                    <h2 class="h5">Belum ada jalur belajar</h2>
                    <p class="text-secondary mb-0">Tambahkan jalur belajar melalui seeder untuk menampilkan kurikulum.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
