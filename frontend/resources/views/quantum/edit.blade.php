@extends('quantum.layout')

@section('title', 'Edit ' . $quantumTopic->title)

@section('content')
<div class="container py-4 py-lg-5" style="max-width:980px">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('quantum-topics.show', $quantumTopic) }}" class="text-decoration-none small text-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali ke materi</a>
            <h1 class="h2 fw-bold mt-2 mb-0">Edit materi</h1>
        </div>
    </div>
    <form action="{{ route('quantum-topics.update', $quantumTopic) }}" method="POST" class="card-clean p-4 p-lg-5">
        @method('PUT')
        @include('quantum._form', ['topic' => $quantumTopic])
        <div class="d-flex justify-content-end gap-2 border-top mt-4 pt-4">
            <a href="{{ route('quantum-topics.show', $quantumTopic) }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary-custom">Perbarui materi</button>
        </div>
    </form>
</div>
@endsection
