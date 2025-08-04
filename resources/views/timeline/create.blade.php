<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Acara Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Tambah Acara Baru</h1>
            <a href="{{ route('timeline.index') }}" class="btn btn-secondary">Kembali ke Timeline</a>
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

        <form action="{{ route('timeline.store') }}" method="POST">
            @csrf {{-- Token CSRF untuk keamanan --}}
            <div class="mb-3">
                <label for="title" class="form-label">Judul Acara:</label>
                <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi:</label>
                <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="event_date" class="form-label">Tanggal & Waktu Acara:</label>
                <input type="datetime-local" class="form-control" id="event_date" name="event_date" value="{{ old('event_date') }}" required>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Lokasi:</label>
                <input type="text" class="form-control" id="location" name="location" value="{{ old('location') }}">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Acara</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>