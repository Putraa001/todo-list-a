<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
    ];

    // Jika Anda ingin mengcasts event_date sebagai objek Carbon secara otomatis
    protected $casts = [
        'event_date' => 'datetime',
    ];
}