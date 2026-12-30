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
            <article class="card-clean p-4 p-lg-5 mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-secondary border">{{ $quantumTopic->category }}</span>
                        <span class="badge-level level-{{ strtolower($quantumTopic->difficulty) }}">{{ $quantumTopic->difficulty }}</span>
                        @unless($quantumTopic->published)<span class="badge text-bg-secondary">Draf</span>@endunless
                    </div>
                    <div class="small text-secondary">
                        <i class="bi bi-eye me-1"></i>{{ $quantumTopic->views_count }}x dilihat
                        <span class="mx-1">·</span>
                        <i class="bi bi-check2-circle me-1"></i>{{ $quantumTopic->completion_count }} selesai
                    </div>
                </div>
                <h1 class="fw-bold mb-3" style="letter-spacing:-.04em">{{ $quantumTopic->title }}</h1>
                <p class="lead text-secondary">{{ $quantumTopic->summary }}</p>

                @if($quantumTopic->prerequisites || $quantumTopic->learning_outcomes)
                    <div class="row g-3 my-3">
                        @if($quantumTopic->prerequisites)
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <div class="small fw-bold text-uppercase text-secondary mb-1">Prasyarat</div>
                                    <div class="small">{{ $quantumTopic->prerequisites }}</div>
                                </div>
                            </div>
                        @endif
                        @if($quantumTopic->learning_outcomes)
                            <div class="col-md-6">
                                <div class="p-3 rounded-3 bg-light border h-100">
                                    <div class="small fw-bold text-uppercase text-secondary mb-1">Target capaian</div>
                                    <ul class="small mb-0 ps-3">
                                        @foreach(array_filter(preg_split('/\r\n|\r|\n/', $quantumTopic->learning_outcomes)) as $outcome)
                                            <li>{{ $outcome }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

                <hr class="my-4">
                <div class="lh-lg" style="white-space:pre-line">{{ $quantumTopic->description }}</div>

                @if($quantumTopic->equation)
                    <h2 class="h5 fw-bold mt-5 mb-3">Notasi inti</h2>
                    <div class="equation">{{ $quantumTopic->equation }}</div>
                @endif

                @if($quantumTopic->code_example)
                    <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
                        <h2 class="h5 fw-bold mb-0">Contoh implementasi</h2>
                        <button type="button" class="btn btn-sm btn-ghost" onclick="copyCodeSnippet(this)">
                            <i class="bi bi-clipboard me-1"></i>Salin kode
                        </button>
                    </div>
                    <pre class="code-block mb-0"><code id="topic-code-snippet">{{ $quantumTopic->code_example }}</code></pre>
                @endif
            </article>

            <section class="card-clean p-4 p-lg-5 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Latihan Pemahaman</h2>
                    <span class="badge bg-light text-secondary border">{{ $quantumTopic->quizzes->count() }} soal</span>
                </div>

                @forelse($quantumTopic->quizzes as $quiz)
                    @php
                        $result = session('quiz_result');
                        $hasResult = is_array($result) && ($result['quiz_id'] ?? null) === $quiz->getKey();
                    @endphp
                    <div class="border rounded-3 p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div class="fw-semibold">{{ $loop->iteration }}. {{ $quiz->question }}</div>
                            <form action="{{ route('quantum-topics.quizzes.destroy', [$quantumTopic, $quiz]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Hapus soal"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                        <form action="{{ route('quantum-topics.quizzes.check', [$quantumTopic, $quiz]) }}" method="POST">
                            @csrf
                            <div class="d-grid gap-2 mb-3">
                                @foreach($quiz->options as $index => $option)
                                    <label class="d-flex align-items-center gap-2 p-2 rounded border bg-light">
                                        <input type="radio" name="selected_index" value="{{ $index }}" required @checked($hasResult && ($result['selected_index'] ?? -1) === $index)>
                                        <span class="small">{{ $option }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary-custom">Periksa Jawaban</button>
                        </form>
                        @if($hasResult)
                            <div class="alert {{ $result['correct'] ? 'alert-success' : 'alert-warning' }} mt-3 mb-0 py-2 px-3 small">
                                <strong>{{ $result['correct'] ? 'Benar!' : 'Kurang tepat.' }}</strong>
                                @if(!empty($result['explanation']))
                                    <span class="ms-1">{{ $result['explanation'] }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-secondary small mb-3">Belum ada soal latihan untuk materi ini.</p>
                @endforelse

                <details class="mt-3">
                    <summary class="small fw-bold text-decoration-none" style="color:var(--navy);cursor:pointer">+ Tambah pertanyaan kuis</summary>
                    <form action="{{ route('quantum-topics.quizzes.store', $quantumTopic) }}" method="POST" class="row g-2 mt-2 pt-3 border-top">
                        @csrf
                        <div class="col-12">
                            <input name="question" class="form-control form-control-sm" placeholder="Pertanyaan kuis" required maxlength="255">
                        </div>
                        @for($i = 0; $i < 4; $i++)
                            <div class="col-md-6">
                                <input name="options[]" class="form-control form-control-sm" placeholder="Opsi {{ $i + 1 }}" required maxlength="180">
                            </div>
                        @endfor
                        <div class="col-md-4">
                            <select name="correct_index" class="form-select form-select-sm" required>
                                <option value="0">Jawaban: Opsi 1</option>
                                <option value="1">Jawaban: Opsi 2</option>
                                <option value="2">Jawaban: Opsi 3</option>
                                <option value="3">Jawaban: Opsi 4</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <input name="explanation" class="form-control form-control-sm" placeholder="Penjelasan singkat (opsional)" maxlength="1000">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-sm btn-primary-custom">Simpan Soal</button>
                        </div>
                    </form>
                </details>
            </section>

            <section class="card-clean p-4 p-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Catatan Belajar</h2>
                    <span class="badge bg-light text-secondary border">{{ $quantumTopic->notes->count() }} catatan</span>
                </div>

                <form action="{{ route('quantum-topics.notes.store', $quantumTopic) }}" method="POST" class="row g-2 mb-4">
                    @csrf
                    <div class="col-md-4">
                        <input name="author_name" class="form-control" placeholder="Nama penulis" value="{{ old('author_name') }}" required maxlength="80">
                    </div>
                    <div class="col-md-8">
                        <input name="content" class="form-control" placeholder="Tulis ringkasan atau pertanyaan belajar..." value="{{ old('content') }}" required maxlength="2000">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-sm btn-primary-custom">Tambah Catatan</button>
                    </div>
                </form>

                <div class="d-grid gap-3">
                    @forelse($quantumTopic->notes as $note)
                        <div class="border rounded-3 p-3 bg-light">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold small">{{ $note->author_name }}</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="small text-secondary">{{ $note->created_at->diffForHumans() }}</span>
                                    <form action="{{ route('quantum-topics.notes.destroy', [$quantumTopic, $note]) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger p-0" title="Hapus catatan"><i class="bi bi-x-lg"></i></button>
                                    </form>
                                </div>
                            </div>
                            <p class="small mb-0 text-secondary">{{ $note->content }}</p>
                        </div>
                    @empty
                        <p class="text-secondary small mb-0">Belum ada catatan belajar untuk materi ini.</p>
                    @endforelse
                </div>
            </section>
        </div>
        <aside class="col-lg-4">
            <div class="card-clean p-4 mb-3">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="brand-mark" style="width:44px;height:44px"><i class="bi bi-clock-history"></i></div>
                    <div><div class="text-secondary small">Waktu belajar</div><div class="fw-bold">{{ $quantumTopic->estimated_minutes }} menit</div></div>
                </div>
                <div class="d-grid gap-2">
                    <form action="{{ route('quantum-topics.complete', $quantumTopic) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary-custom w-100">
                            <i class="bi bi-check2-circle me-1"></i>Tandai selesai
                        </button>
                    </form>
                    <form action="{{ route('quantum-topics.bookmark', $quantumTopic) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-ghost w-100">
                            <i class="bi {{ $quantumTopic->is_bookmarked ? 'bi-bookmark-fill text-warning' : 'bi-bookmark' }} me-1"></i>
                            {{ $quantumTopic->is_bookmarked ? 'Tersimpan' : 'Simpan materi' }}
                        </button>
                    </form>
                    <a href="{{ route('quantum-topics.export', $quantumTopic) }}" class="btn btn-ghost w-100">
                        <i class="bi bi-filetype-json me-1"></i>Ekspor JSON
                    </a>
                    <a href="{{ route('quantum-topics.edit', $quantumTopic) }}" class="btn btn-ghost"><i class="bi bi-pencil me-1"></i>Edit materi</a>
                    <form action="{{ route('quantum-topics.destroy', $quantumTopic) }}" method="POST" onsubmit="return confirm('Hapus materi ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-ghost w-100 text-danger"><i class="bi bi-trash me-1"></i>Hapus materi</button>
                    </form>
                </div>
            </div>

            @if($quantumTopic->learningPaths->isNotEmpty())
                <div class="card-clean p-4 mb-3">
                    <h2 class="h6 fw-bold mb-3">Bagian dari jalur belajar</h2>
                    <div class="d-grid gap-2">
                        @foreach($quantumTopic->learningPaths as $path)
                            <a href="{{ route('learning-paths.show', $path) }}" class="text-decoration-none p-2 rounded border bg-light text-dark small fw-semibold">
                                <i class="bi bi-signpost-split me-1 text-secondary"></i>{{ $path->title }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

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

@section('scripts')
<script>
function copyCodeSnippet(button) {
    const code = document.getElementById('topic-code-snippet');
    if (!code || !navigator.clipboard) {
        return;
    }
    navigator.clipboard.writeText(code.textContent).then(() => {
        const original = button.innerHTML;
        button.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin';
        setTimeout(() => { button.innerHTML = original; }, 1600);
    });
}
</script>
@endsection
