<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timeline Acara & Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding-top: 20px; }
        .timeline-container { max-width: 800px; margin: auto; }
        .timeline-item {
            border-left: 3px solid; /* Akan diatur oleh kelas status/tipe */
            padding-left: 20px;
            margin-bottom: 20px;
            position: relative;
        }
        /* Gaya untuk tipe item (Event vs Task) */
        .timeline-item.event { border-color: #007bff; } /* Biru untuk Acara */
        .timeline-item.event:before { background-color: #007bff; }

        .timeline-item.task { border-color: #6f42c1; } /* Ungu untuk Tugas */
        .timeline-item.task:before { background-color: #6f42c1; }

        /* Gaya untuk status item */
        .timeline-item.status-upcoming { border-color: #28a745; } /* Hijau */
        .timeline-item.status-overdue { border-color: #dc3545; } /* Merah */
        .timeline-item.status-completed { border-color: #6c757d; } /* Abu-abu */
        .timeline-item.status-past { border-color: #ffc107; } /* Kuning untuk acara yang sudah lewat */


        .timeline-item:before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            /* Warna akan diatur oleh kelas tipe item */
        }
        .timeline-item-date {
            font-size: 0.9em;
            color: #6c757d;
        }
        .status-badge {
            font-size: 0.75em;
            padding: .25em .4em;
            border-radius: .25rem;
            vertical-align: middle;
            margin-left: 5px;
            font-weight: bold;
        }
        .status-badge.upcoming { background-color: #28a745; color: white; }
        .status-badge.overdue { background-color: #dc3545; color: white; }
        .status-badge.completed { background-color: #6c757d; color: white; }
        .status-badge.past { background-color: #ffc107; color: #212529; } /* Teks hitam untuk latar kuning */
    </style>
</head>
<body>
    <div class="container timeline-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="mb-0">Timeline Acara & Tugas</h1>
            {{-- Tombol Tambah Acara Baru --}}
            <a href="{{ route('timeline.create') }}" class="btn btn-success">Tambah Acara Baru</a>
        </div>

        {{-- Pesan Sukses (jika ada) --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Filter -->
        <form action="{{ route('timeline.index') }}" method="GET" class="mb-4 p-3 border rounded bg-light">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="dateFilter" class="form-label">Filter Tanggal:</label>
                    <input type="date" class="form-control" id="dateFilter" name="date" value="{{ $filterDate }}">
                </div>
                <div class="col-md-4">
                    <label for="limit" class="form-label">Jumlah Tampilkan:</label>
                    <input type="number" class="form-control" id="limit" name="limit" value="{{ $limit }}" min="1" max="50">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">Terapkan Filter</button>
                </div>
            </div>
        </form>

        <!-- Daftar Acara & Tugas -->
        @if ($combinedItems->isEmpty())
            <p class="alert alert-info">Tidak ada acara atau tugas yang ditemukan untuk kriteria ini.</p>
        @else
            <div class="timeline">
                {{-- Loop melalui combinedItems (gabungan acara dan tugas) --}}
                @foreach ($combinedItems as $item)
                    {{-- Tambahkan kelas berdasarkan tipe dan status untuk styling --}}
                    <div class="timeline-item {{ $item->type }} status-{{ strtolower($item->status) }}">
                        <p class="timeline-item-date">
                            {{-- Format tanggal berdasarkan display_date --}}
                            {{ \Carbon\Carbon::parse($item->display_date)->locale('id')->isoFormat('dddd, D MMMM YYYY [pukul] HH:mm') }}
                            {{-- Tampilkan badge status --}}
                            <span class="status-badge {{ strtolower($item->status) }}">{{ $item->status }}</span>
                        </p>
                        <h4>
                            {{-- Tampilkan badge tipe (Acara atau Tugas) --}}
                            @if ($item->type == 'event')
                                <span class="badge bg-primary">Acara</span>
                            @elseif ($item->type == 'task')
                                <span class="badge bg-secondary">Tugas</span>
                            @endif
                            {{ $item->title }}
                        </h4>
                        <p>{{ $item->description }}</p>
                        @if ($item->type == 'event' && $item->location)
                            <small class="text-muted">Lokasi: {{ $item->location }}</small>
                        @endif
                        <div class="mt-2">
                            {{-- Tombol Aksi (Edit/Hapus) berdasarkan Tipe Item --}}
                            @if ($item->type == 'event')
                                <a href="{{ route('timeline.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit Acara</a>
                                <form action="{{ route('timeline.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus acara ini?')">Hapus Acara</button>
                                </form>
                            @elseif ($item->type == 'task')
                                {{-- Menggunakan rute 'tasks' untuk edit/hapus tugas --}}
                                <a href="{{ route('tasks.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit Tugas</a>
                                <form action="{{ route('tasks.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus tugas ini?')">Hapus Tugas</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>