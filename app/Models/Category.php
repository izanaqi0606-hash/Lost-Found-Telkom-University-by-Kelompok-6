<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kategori',
    ];

    // Relasi: 1 Kategori memiliki banyak laporan barang
    public function items()
    {
        return $this->hasMany(Item::class);
    }
}