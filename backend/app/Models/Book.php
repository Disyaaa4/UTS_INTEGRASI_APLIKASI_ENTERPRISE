<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $table = 'books';

    // Field yang bisa diisi (mass assignment)
    protected $fillable = [
        'Judul',
        'Pengarang',
        'Penerbit',
        'Tahun_terbit',
        'Jumlah_halaman',
        'Kategori',
        'ISBN',
        'Status'
    ];

    // Tidak perlu timestamps jika tidak menggunakan created_at dan updated_at
    // public $timestamps = false;
}
