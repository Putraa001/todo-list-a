<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\DashboardController; // <<< PENTING: Import DashboardController

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// !!! KODE PERUBAHAN UTAMA: Mengarahkan URL root '/' ke DashboardController@index !!!
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


// Rute untuk Fitur Timeline
Route::resource('timeline', EventController::class);

// Rute untuk Fitur Tasks
Route::resource('tasks', TaskController::class);

// Jika Anda memiliki rute lain yang sebelumnya menggunakan '/' sebagai halaman utama,
// Anda bisa memindahkannya atau menyesuaikannya.
// Contoh: Jika sebelumnya ada Route::get('/', function() { return view('welcome'); });
// Maka baris di atas akan menggantikannya.