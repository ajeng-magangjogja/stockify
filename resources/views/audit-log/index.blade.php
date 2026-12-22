<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Riwayat Aktivitas | Stockify</title>
</head>

<body class="min-h-screen overflow-x-hidden bg-[#FAF5EF] font-sans text-[#5F493D]">

    @include('partials.akses-alert')
    @include('partials.sidebar')

    <main class="min-h-screen w-full px-4 py-6 md:ml-[255px] md:w-[calc(100%-255px)] md:px-8 md:py-8 lg:px-10">

        <div class="mx-auto w-full max-w-[1450px]">

            {{-- HEADER --}}
            <div class="mb-7 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-xl font-semibold tracking-tight text-[#765746] md:text-2xl">
                        Riwayat Aktivitas
                    </h1>
                    <p class="mt-1 text-xs text-[#A18B7D] md:text-sm">
                        Catatan aktivitas pengguna selama menggunakan Stockify.
                    </p>
                </div>

                @include('partials.user-dropdown')
            </div>

            {{-- INFORMASI --}}
            <div class="mb-6 rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="rounded-xl bg-[#F3E9DF] p-3 text-[#8B6B56]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                            <path d="M3 3v5h5"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#765746]">
                            Log Aktivitas Pengguna
                        </h2>
                        <p class="mt-1 text-xs text-[#A18B7D]">
                            Menampilkan catatan aktivitas yang tersimpan di sistem.
                        </p>
                    </div>
                </div>
            </div>

            {{-- TABEL AUDIT LOG --}}
            <div class="min-w-0 rounded-2xl border border-[#EDE2D8] bg-white p-5 shadow-sm">

                <div class="mb-5">
                    <h2 class="text-sm font-semibold text-[#765746] sm:text-base">
                        Daftar Riwayat Aktivitas
                    </h2>
                    <p class="mt-1 text-[11px] text-[#A18B7D]">
                        Riwayat aktivitas terbaru ditampilkan terlebih dahulu.
                    </p>
                </div>

                <div class="w-full overflow-x-auto rounded-xl border border-[#EDE2D8]">
                    <table class="w-full min-w-[750px] border-collapse text-left text-xs">

                        <thead class="bg-[#F3E9DF] text-[#765746]">
                            <tr>
                                <th class="whitespace-nowrap px-4 py-3 font-semibold">No</th>
                                <th class="whitespace-nowrap px-4 py-3 font-semibold">Pengguna</th>
                                <th class="whitespace-nowrap px-4 py-3 font-semibold">Aktivitas</th>
                                <th class="whitespace-nowrap px-4 py-3 font-semibold">Keterangan</th>
                                <th class="whitespace-nowrap px-4 py-3 font-semibold">Waktu</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#EDE2D8]">

                            @forelse($auditLogs as $log)
                                <tr class="transition hover:bg-[#FAF5EF]">

                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ $auditLogs->firstItem() + $loop->index }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3 font-medium text-[#765746]">
                                        {{ $log->user->name ?? 'Pengguna tidak tersedia' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ $log->aktivitas }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $log->deskripsi ?? '-' }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ $log->created_at?->format('d/m/Y H:i') ?? '-' }}
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5"
                                        class="px-4 py-10 text-center text-xs text-[#A18B7D]">
                                        Belum ada riwayat aktivitas pengguna.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
               {{-- PAGINATION --}}
                @if($auditLogs->hasPages())
                    <div class="mt-5 flex items-center justify-between">

                        @if ($auditLogs->onFirstPage())
                            <span class="cursor-not-allowed rounded-lg border border-[#EDE2D8] bg-[#F3E9DF] px-5 py-2.5 text-xs font-semibold text-[#A18B7D] opacity-60">
                                « Previous
                            </span>
                        @else
                            <a href="{{ $auditLogs->previousPageUrl() }}"
                            class="rounded-lg border border-[#E2D2C3] bg-[#F3E9DF] px-5 py-2.5 text-xs font-semibold text-[#765746] transition hover:bg-[#E6D5C5]">
                                « Previous
                            </a>
                        @endif

                        @if ($auditLogs->hasMorePages())
                            <a href="{{ $auditLogs->nextPageUrl() }}"
                            class="rounded-lg border border-[#E2D2C3] bg-[#F3E9DF] px-5 py-2.5 text-xs font-semibold text-[#765746] transition hover:bg-[#E6D5C5]">
                                Next »
                            </a>
                        @else
                            <span class="cursor-not-allowed rounded-lg border border-[#EDE2D8] bg-[#F3E9DF] px-5 py-2.5 text-xs font-semibold text-[#A18B7D] opacity-60">
                                Next »
                            </span>
                        @endif

                    </div>
                @endif


            {{-- FOOTER --}}
            <footer class="py-6 text-center text-[11px] text-[#A18B7D]">
                © 2026 STOCKIFY. All Rights Reserved.
            </footer>

        </div>
    </main>

</body>
</html>
