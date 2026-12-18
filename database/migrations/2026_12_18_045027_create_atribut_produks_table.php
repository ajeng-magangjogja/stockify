<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atribut_produks', function (Blueprint $table) {
            $table->id();

            $table->string('jenis'); 
            // ukuran, warna, atau berat

            $table->string('nama_atribut');
            // Contoh: S, Merah, 500 gram

            $table->decimal('nilai_berat', 10, 2)->nullable();
            // Digunakan khusus untuk atribut berat

            $table->string('satuan')->nullable();
            // gram, kg, dan sebagainya

            $table->boolean('aktif')->default(true);

            $table->timestamps();

            $table->index(['jenis', 'aktif']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atribut_produks');
    }
};
