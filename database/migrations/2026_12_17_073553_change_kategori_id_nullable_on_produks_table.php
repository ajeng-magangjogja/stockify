<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);

            $table->unsignedBigInteger('kategori_id')->nullable()->change();

            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategoris')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);

            $table->unsignedBigInteger('kategori_id')->nullable(false)->change();

            $table->foreign('kategori_id')
                ->references('id')
                ->on('kategoris')
                ->cascadeOnDelete();
        });
    }
};
