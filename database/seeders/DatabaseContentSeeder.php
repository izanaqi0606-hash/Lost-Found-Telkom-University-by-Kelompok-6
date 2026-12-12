<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin Default
        User::updateOrCreate(
            ['email' => 'admin@telkomuniversity.ac.id'],
            [
                'name' => 'Admin Logistik Tel-U',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'no_hp' => '081234567890',
            ]
        );

        // 2. Buat Akun User Contoh (Mahasiswa)
        User::updateOrCreate(
            ['email' => 'mahasiswa@student.telkomuniversity.ac.id'],
            [
                'name' => 'Mahasiswa Tel-U',
                'password' => Hash::make('user12345'),
                'role' => 'user',
                'no_hp' => '089876543210',
            ]
        );

        // 3. Buat Kategori Barang Bawaan
        $categories = [
            'KTM & Kartu Identitas',
            'Dompet & Uang',
            'Elektronik (HP, Laptop, Charger, TWS)',
            'Kunci (Motor, Kos, Loker)',
            'Dokumen & Buku',
            'Aksesoris & Tumbler',
            'Lainnya',
        ];

        foreach ($categories as $kategori) {
            Category::firstOrCreate(['nama_kategori' => $kategori]);
        }
    }
}