<style>
    .sidebar {
        width: 255px;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 1000;
        padding: 22px 20px;
        background: linear-gradient(180deg, #D98EAA, #C97898);
        color: white;
        box-shadow: 3px 0 15px rgba(180, 100, 130, 0.12);
        display: flex;
        flex-direction: column;
        box-sizing: border-box;
    }

    .sidebar .logo {
        text-align: center;
        font-size: 23px;
        font-weight: bold;
        letter-spacing: 2px;
        margin-bottom: 25px;
    }

    .sidebar .logo span {
        font-size: 28px;
    }

    .sidebar .menu-title {
        font-size: 10px;
        font-weight: bold;
        letter-spacing: 1.8px;
        margin: 12px 0 9px;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        margin-bottom: 5px;
        color: white;
        text-decoration: none;
        border-radius: 11px;
        font-size: 13px;
        transition: 0.2s;
    }

    .sidebar a span {
        width: 20px;
        text-align: center;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: white;
        color: #BD6688;
        transform: translateX(3px);
    }

    .logout-form {
        margin-top: auto;
        width: 100%;
    }

    .logout-button {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 12px;
        border: none;
        background: transparent;
        color: white;
        text-align: left;
        font-size: 13px;
        cursor: pointer;
        border-radius: 11px;
        transition: 0.2s;
    }

    .logout-button:hover {
        background: white;
        color: #BD6688;
    }
</style>

<aside class="sidebar">

    <div class="logo">
        <span>🌸</span> STOCKIFY
    </div>

    <div class="menu-title">MENU UTAMA</div>

    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span>⌂</span> Dashboard
    </a>

    <a href="{{ route('produk.index') }}"
       class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">
        <span>📦</span> Data Barang
    </a>

    <a href="{{ route('kategori.index') }}"
       class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
        <span>🗂️</span> Data Kategori
    </a>

    <a href="{{ route('supplier.index') }}"
       class="{{ request()->routeIs('supplier.*') ? 'active' : '' }}">
        <span>🏢</span> Data Supplier
    </a>

    <a href="{{ route('transaksi.index') }}"
       class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
        <span>🔄</span> Transaksi
    </a>

    <a href="{{ route('stock-opname.index') }}"
       class="{{ request()->routeIs('stock-opname.*') ? 'active' : '' }}">
        <span>📋</span> Stock Opname
    </a>

    <a href="{{ route('laporan.index') }}"
       class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <span>📊</span> Laporan
    </a>
    <div class="menu-title">AKUN</div>

    <a href="{{ route('profil.index') }}"
       class="{{ request()->routeIs('profil.*') ? 'active' : '' }}">
        <span>👤</span> Profil
    </a>

    <form action="{{ route('logout') }}" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="logout-button">
            <span>↪</span> Keluar
        </button>
    </form>

</aside>
