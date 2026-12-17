<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Tambah Pengguna | STOCKIFY</title>
</head>

<body class="min-h-screen bg-[#fff5f8] font-sans text-[#765464]">

    @include('partials.akses-alert')

    <main class="mx-auto min-h-screen w-full max-w-7xl px-5 py-8 md:px-8 lg:px-10">

        <div class="mx-auto max-w-3xl">

            <!-- Judul Halaman -->
            <div class="mb-5">
                <h1 class="text-2xl font-semibold">Tambah Pengguna</h1>
                <p class="mt-1 text-sm text-[#a68b98]">
                    Tambahkan akun pengguna baru ke Stockify.
                </p>
            </div>

            <!-- Form Tambah Pengguna -->
            <div class="rounded-2xl border border-[#f0dce5] bg-white p-6 shadow-sm md:p-8">

                <h2 class="mb-6 text-base font-semibold">Form Pengguna Baru</h2>

                @if($errors->any())
                    <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                        <p class="mb-2 font-semibold">Periksa kembali data berikut:</p>
                        <ul class="list-inside list-disc space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('users.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Nama -->
                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium">
                            Nama Lengkap
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]"
                            placeholder="Masukkan nama lengkap"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium">
                            Email
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]"
                            placeholder="contoh@email.com"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium">
                            Password
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]"
                            placeholder="Masukkan password"
                        >
                    </div>

                    <!-- Role -->
                    <div>
                        <label for="role" class="mb-2 block text-sm font-medium">
                            Role Pengguna
                        </label>
                        <select
                            id="role"
                            name="role"
                            required
                            class="w-full rounded-xl border border-[#ead5df] bg-[#fffafd] px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-[#f4d5e1]"
                        >
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="manager" {{ old('role') == 'manager' ? 'selected' : '' }}>Manager</option>
                            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                        </select>
                    </div>

                    <!-- Tombol -->
                    <div class="flex flex-wrap justify-end gap-3 border-t border-[#f5e4eb] pt-5">
                        <a
                            href="{{ route('users.index') }}"
                            class="rounded-xl border border-[#ead5df] px-5 py-2.5 text-sm font-medium hover:bg-[#fff5f8]"
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="rounded-xl bg-[#bd6688] px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-[#a95778]"
                        >
                            Simpan Pengguna
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </main>

</body>
</html>
