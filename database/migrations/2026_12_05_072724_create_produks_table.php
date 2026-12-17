<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel produks
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_produk');
            $table->string('kode_produk')->unique();

            $table->foreignId('kategori_id')
                ->constrained('kategoris')
                ->cascadeOnDelete();

            $table->integer('stok')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->string('satuan');
            $table->decimal('harga', 15, 2)->default(0);
            $table->string('ukuran')->nullable();
            $table->string('warna')->nullable();
            $table->decimal('berat', 10, 2)->nullable();

            $table->timestamps();
        });
    }

    // Menghapus tabel produks
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
