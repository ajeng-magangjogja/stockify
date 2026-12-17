<?php

namespace App\Repositories;

use App\Models\Kategori;

class KategoriRepository
{
    public function getAll()
    {
        return Kategori::latest()->get();
    }

    public function findById($id)
    {
        return Kategori::findOrFail($id);
    }

    public function create(array $data)
    {
        return Kategori::create($data);
    }

    public function update(Kategori $kategori, array $data)
    {
        return $kategori->update($data);
    }

   public function hasProducts(Kategori $kategori)
    {
    return $kategori->produks()
        ->where('aktif', true)
        ->exists();
    }

    public function delete(Kategori $kategori)
    {
        return $kategori->delete();
    }
}
