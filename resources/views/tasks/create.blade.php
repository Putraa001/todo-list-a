@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Tambah Tugas Baru</h1>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Kembali ke Daftar Tugas</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Judul Tugas:</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi:</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}" required></textarea>
        </div>
        {{-- <<< TAMBAHKAN INPUT DEADLINE INI >>> --}}
        <div class="mb-3">
            <label for="deadline" class="form-label">Deadline (Opsional):</label>
            <input type="datetime-local" class="form-control" id="deadline" name="deadline" value="{{ old('deadline') }}">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="is_completed" name="is_completed" value="1" {{ old('is_completed') ? 'checked' : '' }}>
            <label class="form-check-label" for="is_completed">Sudah Selesai?</label>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Tugas</button>
    </form>
</div>
@endsection