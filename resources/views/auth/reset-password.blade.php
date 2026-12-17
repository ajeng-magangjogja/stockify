<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Reset Password | STOCKIFY</title>
</head>

<body class="min-h-screen flex items-center justify-center bg-[#fff5f8] px-4 font-sans">

    <div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg shadow-pink-100">

        <div class="mb-6 text-center">
            <div class="mb-3 text-4xl">🌸</div>
            <h1 class="text-2xl font-bold text-[#bd6688]">
                Reset Password
            </h1>
            <p class="mt-2 text-sm text-[#806776]">
                Masukkan email dan password baru akun Stockify kamu.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="mb-2 block text-sm font-medium text-[#765464]">
                    Email Akun
                </label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="Masukkan email akun"
                    class="w-full rounded-lg border border-pink-200 px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-[#765464]">
                    Password Baru
                </label>
                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                    placeholder="Minimal 8 karakter"
                    class="w-full rounded-lg border border-pink-200 px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-[#765464]">
                    Konfirmasi Password
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder="Ulangi password baru"
                    class="w-full rounded-lg border border-pink-200 px-4 py-3 text-sm outline-none focus:border-[#bd6688] focus:ring-2 focus:ring-pink-100"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-[#bd6688] py-3 text-sm font-semibold text-white transition hover:bg-[#a95275]"
            >
                Simpan Password Baru
            </button>
        </form>

        <div class="mt-5 text-center">
            <a href="{{ route('login') }}"
               class="text-sm font-medium text-[#bd6688] hover:underline">
                Kembali ke Login
            </a>
        </div>

    </div>

</body>
</html>
