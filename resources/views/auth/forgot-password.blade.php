<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Lupa Kata Sandi | STOCKIFY</title>
</head>

<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#fff0f5] via-[#fce4ec] to-[#f8bbd0] p-4">

    <div class="w-full max-w-md rounded-3xl bg-white p-8 shadow-xl shadow-[#c77d95]/20 sm:p-10">

        <div class="mb-7 text-center">
            <div class="mb-4 text-5xl">🌸</div>
            <h1 class="text-2xl font-bold text-[#a94e70]">Lupa Kata Sandi?</h1>
            <p class="mt-3 text-sm leading-6 text-[#a58a94]">
                Jangan khawatir! Masukkan email akun Stockify kamu untuk menerima link pengaturan ulang kata sandi.
            </p>
        </div>

        @if (session('status'))
            <div class="mb-5 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-semibold text-[#805467]">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email akun"
                    required
                    autocomplete="email"
                    class="block w-full rounded-xl border border-[#efd5df] bg-[#fff9fb] p-3.5 text-sm text-[#765464] outline-none focus:border-[#d989a5] focus:ring-2 focus:ring-[#fce4ec]"
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-gradient-to-r from-[#d989a5] to-[#c76d91] px-5 py-3.5 text-sm font-bold text-white shadow-md transition hover:brightness-95 focus:ring-4 focus:ring-[#f3c5d4]"
            >
                Kirim Link Reset Password
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm font-semibold text-[#c76d91] hover:underline">
                ← Kembali ke Login
            </a>
        </div>

        <p class="mt-8 text-center text-xs text-[#c2a6b1]">
            © 2026 STOCKIFY. All Rights Reserved.
        </p>

    </div>

</body>
</html>
