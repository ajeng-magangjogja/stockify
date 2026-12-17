<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    // Mengambil seluruh data pengguna
    public function getAll()
    {
        return User::latest()->get();
    }

    // Menambahkan pengguna baru
    public function create(array $data)
    {
        return User::create($data);
    }

    // Memperbarui data pengguna
    public function update(User $user, array $data)
    {
        return $user->update($data);
    }

    // Menghapus pengguna
    public function delete(User $user)
    {
        return $user->delete();
    }
}
