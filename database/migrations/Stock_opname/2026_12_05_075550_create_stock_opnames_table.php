<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Membuat tabel stock_opnames
    public function up(): void
    {
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('kode_opname')->unique();

            $table->foreignId('produk_id')
                ->constrained('produks');

            $table->integer('stok_sistem');
            $table->integer('stok_fisik');
            $table->integer('selisih');
            $table->date('tanggal_opname');
            $table->text('keterangan')->nullable();

            $table->foreignId('user_id')
                ->constrained('users');

            $table->string('status')->default('menunggu');

            $table->timestamps();
        });
    }

    // Menghapus tabel stock_opnames
    public function down(): void
    {
        Schema::dropIfExists('stock_opnames');
    }
};
