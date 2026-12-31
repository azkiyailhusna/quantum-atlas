@extends('quantum.layout')

@section('title', 'Materi Quantum Computing')

@section('content')
<div class="container py-4 py-lg-5">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    <div class="d-flex flex-column flex-lg-row align-lg-items-end justify-content-between gap-3 mb-4">
        <div>
            <div class="text-uppercase fw-bold text-secondary small mb-2" style="letter-spacing:.12em">Learning laboratory</div>
            <h1 class="fw-bold mb-2" style="font-size:clamp(2rem,5vw,3.4rem);letter-spacing:-.055em">Quantum Computing Atlas</h1>
            <p class="text-secondary mb-0">Kumpulan konsep, algoritma, dan eksperimen dari qubit hingga error mitigation.</p>
        </div>
        <a href="{{ route('quantum-topics.create') }}" class="btn btn-primary-custom text-nowrap">
            <i class="bi bi-plus-lg me-1"></i> Materi baru
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3"><div class="card-clean p-3"><div class="text-secondary small">Total materi</div><div class="fs-3 fw-bold">{{ $stats['total'] }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card-clean p-3"><div class="text-secondary small">Terpublikasi</div><div class="fs-3 fw-bold">{{ $stats['published'] }}</div></div></div>
        <div class="col-6 col-lg-3"><div class="card-clean p-3"><div class="text-secondary small">Estimasi belajar</div><div class="fs-3 fw-bold">{{ $stats['minutes'] }} <small class="fs-6 fw-normal text-secondary">menit</small></div></div></div>
        <div class="col-6 col-lg-3"><div class="card-clean p-3"><div class="text-secondary small">Lanjutan & ahli</div><div class="fs-3 fw-bold">{{ $stats['advanced'] }}</div></div></div>
    </div>

    <form method="GET" class="card-clean p-3 mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-secondary"></i></span>
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control border-start-0" placeholder="Cari materi atau konsep">
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach(['Fundamental','Algorithm','Hardware','Mathematics'] as $category)
                        <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <select name="difficulty" class="form-select">
                    <option value="">Semua level</option>
                    @foreach(['Dasar','Menengah','Lanjutan','Ahli'] as $difficulty)
                        <option value="{{ $difficulty }}" @selected(request('difficulty') === $difficulty)>{{ $difficulty }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-lg-2">
                <select name="sort" class="form-select">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                    <option value="popular" @selected(request('sort') === 'popular')>Terpopuler</option>
                    <option value="shortest" @selected(request('sort') === 'shortest')>Durasi tercepat</option>
                </select>
            </div>
            <div class="col-6 col-lg-2 d-flex gap-2">
                <button class="btn btn-primary-custom flex-grow-1" type="submit">Terapkan</button>
                <a class="btn btn-ghost" href="{{ route('quantum-topics.index') }}" title="Reset filter"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
            <div class="col-12 pt-1 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" role="switch" id="bookmarkedOnly" name="bookmarked" value="1" @checked(request()->boolean('bookmarked')) onchange="this.form.submit()">
                    <label class="form-check-label small text-secondary fw-semibold" for="bookmarkedOnly">
                        Hanya materi tersimpan ({{ $stats['bookmarked'] }})
                    </label>
                </div>
                <a href="{{ route('learning-paths.index') }}" class="small fw-semibold text-decoration-none" style="color:var(--navy)">
                    <i class="bi bi-signpost-split me-1"></i>Lihat Jalur Belajar Terstruktur
                </a>
            </div>
        </div>
    </form>

    <div class="row g-3">
        @forelse($topics as $topic)
            <div class="col-md-6 col-xl-4">
                <article class="card-clean h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-secondary border">{{ $topic->category }}</span>
                            @if($topic->is_bookmarked)
                                <span class="badge bg-warning-subtle text-warning-emphasis border" title="Tersimpan"><i class="bi bi-bookmark-fill"></i></span>
                            @endif
                        </div>
                        <span class="badge-level level-{{ strtolower($topic->difficulty) }}">{{ $topic->difficulty }}</span>
                    </div>
                    <h2 class="h5 fw-bold mb-2">{{ $topic->title }}</h2>
                    <p class="text-secondary small flex-grow-1">{{ $topic->summary }}</p>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3 mt-2">
                        <span class="small text-secondary">
                            <i class="bi bi-clock me-1"></i>{{ $topic->estimated_minutes }} mnt
                            <span class="mx-1">·</span>
                            <i class="bi bi-eye me-1"></i>{{ $topic->views_count }}
                        </span>
                        <a href="{{ route('quantum-topics.show', $topic) }}" class="text-decoration-none fw-bold" style="color:var(--navy)">
                            Buka <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="card-clean p-5 text-center">
                    <i class="bi bi-search fs-1 text-secondary"></i>
                    <h2 class="h5 mt-3">Materi tidak ditemukan</h2>
                    <p class="text-secondary">Coba kata kunci atau filter yang berbeda.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $topics->links() }}</div>
</div>
@endsection
