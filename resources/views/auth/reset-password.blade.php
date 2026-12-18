<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Reset Password | STOCKIFY</title>
</head>

<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#FAF5EF] via-[#F3E9DF] to-[#E8D5C4] px-4 py-8 font-sans">

    <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-xl shadow-[#765746]/15 sm:p-10">

        <div class="mb-7 text-center">
            <div class="mb-4 text-5xl">🤎</div>

            <h1 class="text-2xl font-bold text-[#765746]">
                Reset Password
            </h1>

            <p class="mt-3 text-sm leading-6 text-[#A18B7D]">
                Buat kata sandi baru untuk akun Stockify kamu.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
            @csrf

            @guest
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-[#765746]">
                        Email Akun
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="Masukkan email akun"
                        class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-3.5 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]"
                    >
                </div>
            @else
                <div class="rounded-xl border border-[#EDE2D8] bg-[#FAF5EF] p-4">
                    <p class="text-xs text-[#A18B7D]">Akun yang sedang digunakan</p>
                    <p class="mt-1 text-sm font-semibold text-[#765746]">
                        {{ auth()->user()->email }}
                    </p>
                </div>
            @endguest

            <div>
                <label for="password" class="mb-2 block text-sm font-semibold text-[#765746]">
                    Password Baru
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-3.5 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]"
                >
            </div>

            <div>
                <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#765746]">
                    Konfirmasi Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                    class="block w-full rounded-xl border border-[#E8D5C4] bg-[#FAF5EF] p-3.5 text-sm text-[#5F493D] outline-none transition focus:border-[#B78B72] focus:ring-2 focus:ring-[#E8D5C4]"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-[#8B6B56] to-[#765746] px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-[#765746]/20 transition hover:brightness-110 focus:outline-none focus:ring-4 focus:ring-[#E8D5C4]"
            >
                Simpan Password Baru
            </button>
        </form>

        <div class="mt-6 text-center">
            @auth
                <a href="{{ route('dashboard') }}"
                    class="text-sm font-semibold text-[#8B6B56] hover:text-[#765746] hover:underline">
                    ← Kembali ke Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="text-sm font-semibold text-[#8B6B56] hover:text-[#765746] hover:underline">
                    ← Kembali ke Login
                </a>
            @endauth
        </div>

        <p class="mt-8 text-center text-xs text-[#A18B7D]">
            © 2026 STOCKIFY. All Rights Reserved.
        </p>

    </div>

</body>
</html>
