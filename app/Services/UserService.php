<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserService
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    // Mengambil seluruh pengguna
    public function getAll()
    {
        return $this->userRepository->getAll();
    }

    // Menambahkan pengguna baru
    public function create(array $data)
    {
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,manager,staff',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        $validated['password'] = Hash::make($validated['password']);

        return $this->userRepository->create($validated);
    }

    // Memperbarui pengguna
    public function update(User $user, array $data)
    {
        $validator = Validator::make($data, [
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,manager,staff',
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        $validated = $validator->validated();

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        return $this->userRepository->update($user, $validated);
    }

    // Menghapus pengguna
    public function delete(User $user, int $currentUserId)
    {
        if ($user->id === $currentUserId) {
            return [
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun sendiri.',
            ];
        }

        $this->userRepository->delete($user);

        return [
            'success' => true,
            'message' => 'Pengguna berhasil dihapus.',
        ];
    }
}
