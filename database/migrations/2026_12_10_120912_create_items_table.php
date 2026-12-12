<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->enum('jenis_laporan', ['hilang', 'temuan']);
            $table->string('nama_barang');
            $table->text('deskripsi');
            $table->string('lokasi_kejadian');
            $table->date('tanggal_kejadian');
            $table->string('foto_barang')->nullable();
            $table->enum('status', ['pending', 'aktif', 'selesai', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};