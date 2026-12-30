@extends('quantum.layout')

@section('title', $quantumTopic->title)

@section('content')
<div class="container py-4 py-lg-5">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif
    <a href="{{ route('quantum-topics.index') }}" class="text-decoration-none small text-secondary"><i class="bi bi-arrow-left me-1"></i>Semua materi</a>

    <div class="row g-4 mt-1">
        <div class="col-lg-8">
            <article class="card-clean p-4 p-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-light text-secondary border">{{ $quantumTopic->category }}</span>
                    <span class="badge-level level-{{ strtolower($quantumTopic->difficulty) }}">{{ $quantumTopic->difficulty }}</span>
                    @unless($quantumTopic->published)<span class="badge text-bg-secondary">Draf</span>@endunless
                </div>
                <h1 class="fw-bold mb-3" style="letter-spacing:-.04em">{{ $quantumTopic->title }}</h1>
                <p class="lead text-secondary">{{ $quantumTopic->summary }}</p>
                <hr class="my-4">
                <div class="lh-lg" style="white-space:pre-line">{{ $quantumTopic->description }}</div>

                @if($quantumTopic->equation)
                    <h2 class="h5 fw-bold mt-5 mb-3">Notasi inti</h2>
                    <div class="equation">{{ $quantumTopic->equation }}</div>
                @endif

                @if($quantumTopic->code_example)
                    <h2 class="h5 fw-bold mt-5 mb-3">Contoh implementasi</h2>
                    <pre class="code-block mb-0"><code>{{ $quantumTopic->code_example }}</code></pre>
                @endif
            </article>
        </div>
        <aside class="col-lg-4">
            <div class="card-clean p-4 mb-3">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="brand-mark" style="width:44px;height:44px"><i class="bi bi-clock-history"></i></div>
                    <div><div class="text-secondary small">Waktu belajar</div><div class="fw-bold">{{ $quantumTopic->estimated_minutes }} menit</div></div>
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('quantum-topics.edit', $quantumTopic) }}" class="btn btn-primary-custom"><i class="bi bi-pencil me-1"></i>Edit materi</a>
                    <form action="{{ route('quantum-topics.destroy', $quantumTopic) }}" method="POST" onsubmit="return confirm('Hapus materi ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-ghost w-100 text-danger"><i class="bi bi-trash me-1"></i>Hapus materi</button>
                    </form>
                </div>
            </div>

            @if($related->isNotEmpty())
                <div class="card-clean p-4">
                    <h2 class="h6 fw-bold mb-3">Materi terkait</h2>
                    <div class="d-grid gap-3">
                        @foreach($related as $item)
                            <a href="{{ route('quantum-topics.show', $item) }}" class="text-decoration-none text-dark border-top pt-3">
                                <div class="small text-secondary">{{ $item->category }}</div>
                                <div class="fw-bold">{{ $item->title }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
