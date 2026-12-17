<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Login | STOCKIFY</title>
</head>

<body class="min-h-screen bg-gradient-to-br from-[#fff0f5] via-[#fce4ec] to-[#f8bbd0] font-sans">

    <main class="flex min-h-screen items-center justify-center p-4 sm:p-6">

        <div class="grid w-full max-w-5xl overflow-hidden rounded-3xl bg-white shadow-2xl shadow-[#c77d95]/20 lg:min-h-[570px] lg:grid-cols-2">

            <!-- BAGIAN KIRI -->
            <section class="flex flex-col justify-center bg-gradient-to-br from-[#d989a5] via-[#e9a9bd] to-[#f3c5d4] px-8 py-10 text-white sm:px-12 lg:px-12">

                <h1 class="text-3xl font-bold tracking-wider sm:text-4xl">
                    🌸 STOCKIFY
                </h1>

                <p class="mt-8 max-w-md text-sm leading-7 text-white/95 sm:text-base">
                    Kelola persediaan barang dengan lebih mudah, cepat, dan efisien.
                </p>

                <div class="my-10 text-center text-6xl sm:text-7xl">
                    📦 🛍️ 📊
                </div>

                <div class="space-y-4 text-sm sm:text-base">
                    <p>✨ Manajemen stok barang</p>
                    <p>🌷 Pantau persediaan</p>
                    <p>💗 Kelola bisnis lebih mudah</p>
                </div>

            </section>

            <!-- BAGIAN KANAN -->
            <section class="flex flex-col justify-center px-7 py-10 sm:px-12 lg:px-12">

                <h2 class="text-3xl font-bold text-[#a94e70]">
                    Welcome Back!
                </h2>

                <p class="mt-3 text-sm leading-6 text-[#a58a94] sm:text-base">
                    Senang melihatmu kembali 💗
                    <br>
                    Silakan login ke akun Stockify.
                </p>

                <!-- PESAN ERROR -->
                @if ($errors->any())
                    <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if (session('status'))
                    <div class="mt-6 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- FORM LOGIN -->
                <form action="{{ url('/login') }}" method="POST" class="mt-7 space-y-5">
                    @csrf

                    <!-- EMAIL -->
                    <div>
                        <label for="email" class="mb-2 block text-sm font-semibold text-[#805467]">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email"
                            autocomplete="email"
                            required
                            class="block w-full rounded-xl border border-[#efd5df] bg-[#fff9fb] p-3.5 text-sm text-[#765464] outline-none transition focus:border-[#d989a5] focus:ring-2 focus:ring-[#fce4ec]"
                        >
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="block text-sm font-semibold text-[#805467]">
                                Password
                            </label>
                        </div>

                        <div class="relative">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                                class="block w-full rounded-xl border border-[#efd5df] bg-[#fff9fb] p-3.5 pr-20 text-sm text-[#765464] outline-none transition focus:border-[#d989a5] focus:ring-2 focus:ring-[#fce4ec]"
                            >

                            <button
                                type="button"
                                id="toggleButton"
                                onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-[#b76e8a] hover:text-[#a94e70]"
                            >
                                Lihat
                            </button>
                        </div>
                        <div class="mt-2 text-right">
                            <a href="{{ url('/forgot-password') }}"
                                class="text-xs font-semibold text-[#c76d91] hover:text-[#a94e70] hover:underline">
                                    Lupa Kata Sandi?
                            </a>
                        </div>
                    </div>

                    <!-- TOMBOL LOGIN -->
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-gradient-to-r from-[#d989a5] to-[#c76d91] px-5 py-3.5 text-sm font-bold text-white shadow-md shadow-[#c76d91]/20 transition hover:brightness-95 focus:outline-none focus:ring-4 focus:ring-[#f3c5d4]"
                    >
                        Login →
                    </button>

                </form>

                <!-- DAFTAR AKUN -->
                <p class="mt-6 text-center text-sm text-[#a58a94]">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-[#c76d91] hover:underline">
                        Daftar sekarang
                    </a>
                </p>

                <!-- FOOTER -->
                <div class="mt-10 text-center text-xs text-[#c2a6b1]">
                    © 2026 STOCKIFY. All Rights Reserved.
                </div>

            </section>

        </div>

    </main>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const button = document.getElementById('toggleButton');

            if (password.type === 'password') {
                password.type = 'text';
                button.textContent = 'Sembunyi';
            } else {
                password.type = 'password';
                button.textContent = 'Lihat';
            }
        }
    </script>

</body>
</html>
