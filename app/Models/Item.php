<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'jenis_laporan',
        'nama_barang',
        'deskripsi',
        'lokasi_kejadian',
        'tanggal_kejadian',
        'foto_barang',
        'status',
    ];

    // Relasi: Laporan dimiliki oleh 1 User (Pelapor)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Laporan termasuk dalam 1 Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: 1 Barang bisa memiliki banyak pengajuan klaim
    public function claims()
    {
        return $this->hasMany(Claim::class);
    }
}