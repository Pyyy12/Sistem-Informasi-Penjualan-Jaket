<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jakets', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jaket')->unique();
            $table->string('nama_jaket');
            $table->string('kategori');
            $table->string('ukuran');
            $table->string('warna');
            $table->integer('stok');
            $table->decimal('harga', 15, 2);
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jakets');
    }
};