<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event; // Import model Event
use App\Models\Task;  // <<< PENTING: Import model Task
use Carbon\Carbon;    // Import Carbon untuk manipulasi tanggal

class EventController extends Controller
{
    /**
     * Menampilkan daftar acara dan tugas (timeline).
     */
    public function index(Request $request)
    {
        $filterDate = $request->input('date');
        $limit = $request->input('limit', 10);

        // 1. Ambil Data Acara (Events)
        $eventsQuery = Event::orderBy('event_date', 'asc');
        if ($filterDate) {
            // Filter acara berdasarkan tanggal spesifik
            $eventsQuery->whereDate('event_date', $filterDate);
        } else {
            // Jika tidak ada filter tanggal spesifik, tampilkan acara dari hari ini dan masa depan
            $eventsQuery->where('event_date', '>=', Carbon::today());
        }
        $events = $eventsQuery->get()->map(function($item) {
            // Tambahkan properti 'type' untuk identifikasi di view
            $item->type = 'event';
            // Gunakan event_date untuk sorting
            $item->display_date = $item->event_date;
            // Tentukan status untuk acara
            $item->status = 'Upcoming';
            if ($item->event_date->isPast() && !$item->event_date->isToday()) {
                $item->status = 'Past'; // Acara yang sudah lewat
            }
            return $item;
        });

        // 2. Ambil Data Tugas (Tasks) yang Memiliki Deadline
        // Hanya ambil tugas yang memiliki deadline
        $tasksQuery = Task::whereNotNull('deadline')->orderBy('deadline', 'asc');
        if ($filterDate) {
            // Filter tugas berdasarkan tanggal deadline spesifik
            $tasksQuery->whereDate('deadline', $filterDate);
        } else {
            // Jika tidak ada filter tanggal spesifik, tampilkan tugas dari hari ini dan masa depan
            $tasksQuery->where('deadline', '>=', Carbon::today());
        }
        $tasks = $tasksQuery->get()->map(function($item) {
            // Tambahkan properti 'type' untuk identifikasi di view
            $item->type = 'task';
            // Gunakan deadline untuk sorting
            $item->display_date = $item->deadline;
            // Tentukan status untuk tugas
            if ($item->is_completed) {
                $item->status = 'Completed';
            } elseif ($item->deadline && $item->deadline->isPast() && !$item->is_completed) {
                // Jika deadline sudah lewat dan belum selesai
                $item->status = 'Overdue';
            } else {
                $item->status = 'Upcoming';
            }
            return $item;
        });

        // 3. Gabungkan dan Urutkan Kedua Koleksi
        // Gunakan concat untuk menggabungkan, sortBy untuk mengurutkan berdasarkan display_date,
        // dan take untuk membatasi jumlah item sesuai 'limit'
        $combinedItems = $events->concat($tasks)->sortBy('display_date')->take($limit);

        // Teruskan data ke view
        return view('timeline.index', compact('combinedItems', 'filterDate', 'limit'));
    }

    // Metode CRUD lainnya untuk Event (create, store, show, edit, update, destroy)
    // Ini adalah metode yang sudah kita tambahkan di langkah sebelumnya.
    // Pastikan metode-metode ini ada di EventController Anda.

    /**
     * Menampilkan formulir untuk membuat acara baru.
     */
    public function create()
    {
        return view('timeline.create');
    }

    /**
     * Menyimpan acara baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'location' => 'nullable|string|max:255',
        ]);

        Event::create([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'location' => $request->location,
        ]);

        return redirect()->route('timeline.index')
                         ->with('success', 'Acara berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail acara tertentu (opsional, untuk timeline tidak terlalu umum).
     */
    public function show(string $id)
    {
        $event = Event::findOrFail($id);
        return view('timeline.show', compact('event')); // Asumsi Anda punya view show
    }

    /**
     * Menampilkan formulir untuk mengedit acara tertentu.
     */
    public function edit(string $id)
    {
        $event = Event::findOrFail($id);
        return view('timeline.edit', compact('event'));
    }

    /**
     * Memperbarui acara tertentu di database.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'location' => 'nullable|string|max:255',
        ]);

        $event = Event::findOrFail($id);
        $event->update([
            'title' => $request->title,
            'description' => $request->description,
            'event_date' => $request->event_date,
            'location' => $request->location,
        ]);

        return redirect()->route('timeline.index')
                         ->with('success', 'Acara berhasil diperbarui!');
    }

    /**
     * Menghapus acara tertentu dari database.
     */
    public function destroy(string $id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('timeline.index')
                         ->with('success', 'Acara berhasil dihapus!');
    }
}