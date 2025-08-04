<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'is_completed',
        'deadline', // <<< Tambahkan 'deadline' di sini
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'deadline' => 'datetime', // <<< Cast 'deadline' ke objek datetime
    ];
}