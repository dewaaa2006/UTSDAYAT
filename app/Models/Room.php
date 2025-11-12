<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;
    
    // Tentukan nama tabel jika bukan 'rooms'
    protected $table = 'rooms';

    /**
     * Properti $fillable mengizinkan mass assignment untuk kolom ini.
     * Ini penting agar Room::create($request->all()) bekerja.
     */
    protected $fillable = [
        'nama_ruangan',
        'lokasi',
        'kapasitas',
        'tipe_ruangan',
        'status',
    ];
}