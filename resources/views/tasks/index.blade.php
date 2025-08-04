@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">My To-Do List</h1>
        <div>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">Add Task</a>
            <a href="{{ route('timeline.index') }}" class="btn btn-info ms-2">Lihat Timeline</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- <<< BLOK PREVIEW TUGAS BARU >>> --}}
    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Tugas Mendatang (Preview)</h2>
        @if ($previewTasks->isEmpty())
            <p class="text-sm text-gray-600">Tidak ada tugas mendatang yang belum selesai.</p>
        @else
            <ul class="space-y-2">
                @foreach ($previewTasks as $task)
                    <li class="flex items-center text-sm text-gray-700">
                        <input type="checkbox" {{ $task->is_completed ? 'checked' : '' }} class="form-checkbox h-4 w-4 text-blue-600 rounded mr-2" disabled>
                        <span>{{ $task->title }}</span>
                        @if($task->deadline)
                            <span class="ml-auto text-xs text-gray-500">
                                Deadline: {{ \Carbon\Carbon::parse($task->deadline)->locale('id')->isoFormat('D MMM YYYY, HH:mm') }}
                                <span class="badge {{ strtolower($task->status) == 'overdue' ? 'bg-danger' : 'bg-warning text-dark' }} ms-1">{{ $task->status }}</span>
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
        <div class="mt-4 text-right">
            <a href="{{ route('tasks.index') }}" class="text-blue-600 hover:underline text-sm">Lihat Semua Tugas</a>
        </div>
    </div>
    {{-- <<< AKHIR BLOK PREVIEW TUGAS BARU >>> --}}

    {{-- Tabel Semua Tugas (tetap ada di bawah preview) --}}
    @if ($tasks->isEmpty())
        <p>No tasks found. <a href="{{ route('tasks.create') }}">Add one!</a></p>
    @else
        <h2 class="text-xl font-semibold text-gray-800 mb-3">Semua Tugas</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Deadline</th> {{-- Tambahkan kolom Deadline --}}
                    <th>Completed</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>{{ $task->deadline ? \Carbon\Carbon::parse($task->deadline)->locale('id')->isoFormat('D MMM YYYY, HH:mm') : '-' }}</td> {{-- Tampilkan Deadline --}}
                        <td>
                            @if($task->is_completed)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection