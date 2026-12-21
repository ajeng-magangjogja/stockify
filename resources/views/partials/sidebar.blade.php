<aside class="fixed left-0 top-0 z-40 flex h-screen w-[255px] flex-col overflow-y-auto bg-gradient-to-b from-[#8B6B56] to-[#765746] px-5 py-[22px] text-white shadow-[3px_0_15px_rgba(90,65,45,0.12)]">

    {{-- LOGO --}}
    <div class="mb-[25px] flex items-center justify-center gap-2.5">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="27" height="27" viewBox="0 0 24 24"
             fill="none" stroke="currentColor"
             stroke-width="1.7" stroke-linecap="round"
             stroke-linejoin="round">
            <path d="m3 7 9-4 9 4-9 4-9-4Z"/>
            <path d="M3 7v10l9 4 9-4V7"/>
            <path d="M12 11v10"/>
            <path d="m7.5 5 9 4"/>
        </svg>
        <span class="text-[22px] font-bold tracking-[2px]">STOCKIFY</span>
    </div>

    {{-- MENU UTAMA --}}
    <div class="mb-2 mt-3 text-[10px] font-bold tracking-[1.8px] text-[#E8D5C4]">
        MENU UTAMA
    </div>

    {{-- DASHBOARD --}}
    <a href="{{ route('dashboard') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#765746] {{ request()->routeIs('dashboard') ? 'translate-x-[3px] bg-white text-[#765746]' : 'text-white' }}">
        <i data-lucide="layout-dashboard" class="h-[18px] w-[18px] shrink-0"></i>
        Dashboard
    </a>

    {{-- DATA MASTER --}}
    <details id="dropdown-data-master" class="group mb-1">
        <summary class="mb-1 flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-2.5 text-[13px] text-white transition hover:translate-x-[3px] hover:bg-white hover:text-[#765746] [&::-webkit-details-marker]:hidden">
            <span class="flex items-center gap-3">
                <i data-lucide="database" class="h-[18px] w-[18px]"></i>
                Data Master
            </span>
            <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-200 group-open:rotate-180"></i>
        </summary>

        <div class="ml-3 border-l border-[#E8D5C4]/40 pl-3">

            <a href="{{ route('kategori.index') }}"
               class="mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] transition hover:bg-white hover:text-[#765746] {{ request()->routeIs('kategori.*') ? 'bg-white text-[#765746]' : 'text-white' }}">
                <i data-lucide="folder" class="h-4 w-4 shrink-0"></i>
                Data Kategori
            </a>

            <a href="{{ route('produk.index') }}"
               class="mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] transition hover:bg-white hover:text-[#765746] {{ request()->routeIs('produk.*') ? 'bg-white text-[#765746]' : 'text-white' }}">
                <i data-lucide="package" class="h-4 w-4 shrink-0"></i>
                Data Produk
            </a>

            <a href="{{ route('atribut-produk.index') }}"
               class="mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] transition hover:bg-white hover:text-[#765746] {{ request()->routeIs('atribut-produk.*') ? 'bg-white text-[#765746]' : 'text-white' }}">
                <i data-lucide="tags" class="h-4 w-4 shrink-0"></i>
                Atribut Produk
            </a>

            <a href="{{ route('supplier.index') }}"
               class="mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] transition hover:bg-white hover:text-[#765746] {{ request()->routeIs('supplier.*') ? 'bg-white text-[#765746]' : 'text-white' }}">
                <i data-lucide="truck" class="h-4 w-4 shrink-0"></i>
                Data Supplier
            </a>

        </div>
    </details>

    {{-- OPERASIONAL --}}
    <details id="dropdown-operasional" class="group mb-1">
        <summary class="mb-1 flex cursor-pointer list-none items-center justify-between rounded-xl px-3 py-2.5 text-[13px] text-white transition hover:translate-x-[3px] hover:bg-white hover:text-[#765746] [&::-webkit-details-marker]:hidden">
            <span class="flex items-center gap-3">
                <i data-lucide="settings" class="h-[18px] w-[18px]"></i>
                Operasional
            </span>
            <i data-lucide="chevron-down" class="h-4 w-4 transition-transform duration-200 group-open:rotate-180"></i>
        </summary>

        <div class="ml-3 border-l border-[#E8D5C4]/40 pl-3">

            <a href="{{ route('transaksi.index') }}"
               class="mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] transition hover:bg-white hover:text-[#765746] {{ request()->routeIs('transaksi.*') ? 'bg-white text-[#765746]' : 'text-white' }}">
                <i data-lucide="arrow-left-right" class="h-4 w-4 shrink-0"></i>
                Transaksi
            </a>

            <a href="{{ route('stock-opname.index') }}"
               class="mb-1 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[12px] transition hover:bg-white hover:text-[#765746] {{ request()->routeIs('stock-opname.*') ? 'bg-white text-[#765746]' : 'text-white' }}">
                <i data-lucide="clipboard-check" class="h-4 w-4 shrink-0"></i>
                Stock Opname
            </a>

        </div>
    </details>

    {{-- LAPORAN --}}
    <a href="{{ route('laporan.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#765746] {{ request()->routeIs('laporan.*') ? 'translate-x-[3px] bg-white text-[#765746]' : 'text-white' }}">
        <i data-lucide="chart-no-axes-combined" class="h-[18px] w-[18px] shrink-0"></i>
        Laporan
    </a>

    {{-- PENGATURAN --}}
    <div class="mb-2 mt-5 text-[10px] font-bold tracking-[1.8px] text-[#E8D5C4]">
        PENGATURAN
    </div>

    {{-- MANAJEMEN PENGGUNA --}}
    <a href="{{ auth()->user()->role === 'admin' ? route('user.index') : '#' }}"
       @if(auth()->user()->role !== 'admin')
           onclick="event.preventDefault(); alert('Maaf, halaman Manajemen Pengguna hanya dapat diakses oleh Admin.');"
       @endif
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#765746] {{ request()->routeIs('user.*', 'users.*') ? 'translate-x-[3px] bg-white text-[#765746]' : 'text-white' }}">

        <i data-lucide="users" class="h-[18px] w-[18px] shrink-0"></i>
        <span>Manajemen Pengguna</span>

        @if(auth()->user()->role !== 'admin')
            <i data-lucide="lock" class="ml-auto h-3.5 w-3.5 shrink-0 text-[#E8D5C4]"></i>
        @endif
    </a>

    {{-- LOGOUT --}}
    <form action="{{ route('logout') }}" method="POST" class="mt-auto w-full pt-4">
        @csrf
        <button type="submit"
            class="flex w-full items-center gap-3 rounded-xl border-0 bg-transparent px-3 py-2.5 text-left text-[13px] text-white transition hover:bg-white hover:text-[#765746]">
            <i data-lucide="log-out" class="h-[18px] w-[18px] shrink-0"></i>
            Keluar
        </button>
    </form>

</aside>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    // Menyimpan kondisi dropdown meskipun halaman berpindah atau reload
    document.addEventListener('DOMContentLoaded', function () {
        const dropdowns = [
            'dropdown-data-master',
            'dropdown-operasional'
        ];

        dropdowns.forEach(function (id) {
            const dropdown = document.getElementById(id);

            if (!dropdown) return;

            const savedState = sessionStorage.getItem(id);

            if (savedState === 'open') {
                dropdown.open = true;
            } else if (savedState === 'closed') {
                dropdown.open = false;
            }

            dropdown.addEventListener('toggle', function () {
                sessionStorage.setItem(
                    id,
                    dropdown.open ? 'open' : 'closed'
                );
            });
        });
    });
</script>
