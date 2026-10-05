<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Nama tabel (harus string, bukan array)
    protected $table = 'projects';

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'title',
        'description',
        'teknologi',
        'image',
        'status',
    ];
}