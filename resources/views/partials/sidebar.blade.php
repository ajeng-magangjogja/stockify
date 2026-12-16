<aside class="fixed left-0 top-0 z-40 flex h-screen w-[255px] flex-col bg-gradient-to-b from-[#D98EAA] to-[#C97898] px-5 py-[22px] text-white shadow-[3px_0_15px_rgba(180,100,130,0.12)]">

    {{-- Logo --}}
    <div class="mb-[25px] text-center text-[23px] font-bold tracking-[2px]">
        <span class="text-[28px]">🌸</span> STOCKIFY
    </div>

    {{-- Menu Utama --}}
    <div class="mb-2 mt-3 text-[10px] font-bold tracking-[1.8px]">
        MENU UTAMA
    </div>

    <a href="{{ route('dashboard') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('dashboard') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">⌂</span>
        Dashboard
    </a>

    <a href="{{ route('produk.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('produk.*') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">📦</span>
        Data Barang
    </a>

    @if(in_array(auth()->user()->role, ['server', 'admin', 'manager']))
    <a href="{{ route('kategori.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('kategori.*') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">🗂️</span>
        Data Kategori
    </a>
    @endif

    <a href="{{ route('supplier.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('supplier.*') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">🏢</span>
        Data Supplier
    </a>

    <a href="{{ route('transaksi.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('transaksi.*') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">🔄</span>
        Transaksi
    </a>

    <a href="{{ route('stock-opname.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('stock-opname.*') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">📋</span>
        Stock Opname
    </a>

    @if(in_array(auth()->user()->role, ['server', 'admin', 'manager']))
    <a href="{{ route('laporan.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('laporan.*') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">📊</span>
        Laporan
    </a>
    @endif

    {{-- Akun --}}
    <div class="mb-2 mt-5 text-[10px] font-bold tracking-[1.8px]">
        AKUN
    </div>

    <a href="{{ route('profil.index') }}"
       class="mb-1.5 flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] transition hover:translate-x-[3px] hover:bg-white hover:text-[#BD6688] {{ request()->routeIs('profil.*') ? 'translate-x-[3px] bg-white text-[#BD6688]' : 'text-white' }}">
        <span class="w-5 text-center">👤</span>
        Profil
    </a>

    {{-- Logout --}}
    <form action="{{ route('logout') }}" method="POST" class="mt-auto w-full">
        @csrf
        <button type="submit"
            class="flex w-full items-center gap-3 rounded-xl border-0 bg-transparent px-3 py-2.5 text-left text-[13px] text-white transition hover:bg-white hover:text-[#BD6688]">
            <span class="w-5 text-center">↪</span>
            Keluar
        </button>
    </form>

</aside>
