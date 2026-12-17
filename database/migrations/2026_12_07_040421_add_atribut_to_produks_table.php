<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan detail produk
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->string('ukuran')->nullable();
            $table->string('warna')->nullable();
            $table->decimal('berat', 10, 2)->nullable();
        });
    }

    // Menghapus detail produk
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropColumn([
                'ukuran',
                'warna',
                'berat',
            ]);
        });
    }
};
