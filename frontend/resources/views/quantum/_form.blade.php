@csrf
<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label fw-bold">Judul materi</label>
        <input id="title" name="title" class="form-control" value="{{ old('title', $topic->title ?? '') }}" required maxlength="120">
        @error('title')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="slug" class="form-label fw-bold">Slug URL</label>
        <input id="slug" name="slug" class="form-control" value="{{ old('slug', $topic->slug ?? '') }}" required maxlength="160" pattern="[A-Za-z0-9_-]+">
        @error('slug')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="category" class="form-label fw-bold">Kategori</label>
        <select id="category" name="category" class="form-select" required>
            @foreach(['Fundamental','Algorithm','Hardware','Mathematics'] as $category)
                <option value="{{ $category }}" @selected(old('category', $topic->category ?? '') === $category)>{{ $category }}</option>
            @endforeach
        </select>
        @error('category')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="difficulty" class="form-label fw-bold">Tingkat kesulitan</label>
        <select id="difficulty" name="difficulty" class="form-select" required>
            @foreach(['Dasar','Menengah','Lanjutan','Ahli'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(old('difficulty', $topic->difficulty ?? '') === $difficulty)>{{ $difficulty }}</option>
            @endforeach
        </select>
        @error('difficulty')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label for="estimated_minutes" class="form-label fw-bold">Estimasi menit</label>
        <input id="estimated_minutes" name="estimated_minutes" type="number" min="5" max="480" class="form-control" value="{{ old('estimated_minutes', $topic->estimated_minutes ?? 30) }}" required>
        @error('estimated_minutes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="summary" class="form-label fw-bold">Ringkasan singkat</label>
        <input id="summary" name="summary" class="form-control" value="{{ old('summary', $topic->summary ?? '') }}" required maxlength="220">
        @error('summary')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="prerequisites" class="form-label fw-bold">Prasyarat <span class="text-secondary fw-normal">(opsional)</span></label>
        <input id="prerequisites" name="prerequisites" class="form-control" value="{{ old('prerequisites', $topic->prerequisites ?? '') }}" maxlength="255" placeholder="Contoh: Aljabar linear, probabilitas dasar">
        @error('prerequisites')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label for="learning_outcomes" class="form-label fw-bold">Target capaian <span class="text-secondary fw-normal">(opsional, pisahkan per baris)</span></label>
        <textarea id="learning_outcomes" name="learning_outcomes" class="form-control" rows="2" maxlength="3000">{{ old('learning_outcomes', $topic->learning_outcomes ?? '') }}</textarea>
        @error('learning_outcomes')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label for="description" class="form-label fw-bold">Penjelasan</label>
        <textarea id="description" name="description" class="form-control" rows="8" required maxlength="10000">{{ old('description', $topic->description ?? '') }}</textarea>
        @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-5">
        <label for="equation" class="form-label fw-bold">Persamaan <span class="text-secondary fw-normal">(opsional)</span></label>
        <textarea id="equation" name="equation" class="form-control" rows="4" maxlength="1000">{{ old('equation', $topic->equation ?? '') }}</textarea>
        @error('equation')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-7">
        <label for="code_example" class="form-label fw-bold">Contoh kode <span class="text-secondary fw-normal">(opsional)</span></label>
        <textarea id="code_example" name="code_example" class="form-control font-monospace" rows="4" maxlength="10000">{{ old('code_example', $topic->code_example ?? '') }}</textarea>
        @error('code_example')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="published" name="published" value="1" @checked(old('published', $topic->published ?? true))>
            <label class="form-check-label fw-bold" for="published">Publikasikan materi</label>
        </div>
    </div>
</div>
