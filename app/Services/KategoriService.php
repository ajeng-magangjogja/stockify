<?php

namespace App\Services;

use App\Repositories\KategoriRepository;
use Illuminate\Support\Facades\Validator;

class KategoriService
{
    protected $kategoriRepository;

    public function __construct(KategoriRepository $kategoriRepository)
    {
        $this->kategoriRepository = $kategoriRepository;
    }

    public function getAll()
    {
        return $this->kategoriRepository->getAll();
    }

    public function findById($id)
    {
        return $this->kategoriRepository->findById($id);
    }

    // Validasi dan simpan kategori
    public function create(array $data)
    {
        $validated = Validator::make($data, [
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ])->validate();

        return $this->kategoriRepository->create($validated);
    }

    // Validasi dan perbarui kategori
    public function update($id, array $data)
    {
        $validated = Validator::make($data, [
            'nama_kategori' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
        ])->validate();

        $kategori = $this->kategoriRepository->findById($id);

        return $this->kategoriRepository->update($kategori, $validated);
    }

    // Hapus kategori jika tidak digunakan produk
    public function delete($id)
    {
        $kategori = $this->kategoriRepository->findById($id);

        if ($this->kategoriRepository->hasProducts($kategori)) {
            return [
                'success' => false,
                'message' => 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang. Hapus atau pindahkan barang terkait terlebih dahulu.',
            ];
        }

        $this->kategoriRepository->delete($kategori);

        return [
            'success' => true,
            'message' => 'Kategori berhasil dihapus.',
        ];
    }
}
