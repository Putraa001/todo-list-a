<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Carbon\Carbon; // Pastikan ini di-import

class TaskController extends Controller
{
    /**
     * Display a listing of the resource, including a preview.
     */
    public function index()
    {
        // Data untuk tabel utama (semua tugas)
        $tasks = Task::all();

        // Data untuk preview tugas (misalnya, 5 tugas mendatang atau yang belum selesai)
        // Kita bisa ambil tugas yang belum selesai dan memiliki deadline mendatang, atau paling baru
        $previewTasks = Task::where('is_completed', false)
                            ->whereNotNull('deadline') // Hanya yang punya deadline
                            ->where('deadline', '>=', Carbon::today()) // Deadline belum lewat
                            ->orderBy('deadline', 'asc') // Urutkan berdasarkan deadline terdekat
                            ->limit(5) // Batasi 5 tugas untuk preview
                            ->get()
                            ->map(function($task) {
                                // Tambahkan status untuk tampilan preview
                                if ($task->is_completed) {
                                    $task->status = 'Completed';
                                } elseif ($task->deadline && $task->deadline->isPast()) {
                                    $task->status = 'Overdue';
                                } else {
                                    $task->status = 'Upcoming';
                                }
                                return $task;
                            });

        // Teruskan kedua set data ke view
        return view('tasks.index', compact('tasks', 'previewTasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'nullable|date',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'is_completed' => $request->has('is_completed'),
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas telah berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Task::findOrFail($id);
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'nullable|date',
        ]);

        $task = Task::findOrFail($id);
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'is_completed' => $request->has('is_completed'),
            'deadline' => $request->deadline,
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas telah berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas telah berhasil dihapus');
    }
}