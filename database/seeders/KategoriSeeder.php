<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Fashion',
            'Accessories',
            'Sports',
        ];

        foreach ($kategori as $nama) {
            $existing = DB::table('kategoris')
                ->whereRaw('LOWER(nama_kategori) = ?', [strtolower($nama)])
                ->first();

            if ($existing) {
                DB::table('kategoris')
                    ->where('id', $existing->id)
                    ->update([
                        'nama_kategori' => $nama,
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('kategoris')->insert([
                    'nama_kategori' => $nama,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}