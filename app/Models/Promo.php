<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    use HasFactory;

    // Nama tabel (opsional, hanya jika nama tabel tidak jamak dari nama model)
    protected $table = 'promos';

    // Kolom yang boleh diisi (mass assignable)
    protected $fillable = [
        'nama_promo',
        'deskripsi',
        'diskon',
        'tanggal_mulai',
        'tanggal_selesai',
    ];
}
