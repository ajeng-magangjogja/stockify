@extends('layouts.app')

@section('title', 'Tambah Warna Produk | STOCKIFY')

@section('content')
<div class="mx-auto max-w-2xl">

    {{-- HEADER --}}
    <div class="mb-7">
        <h1 class="text-2xl font-semibold text-[#765746]">
            Tambah Warna Produk
        </h1>
        <p class="mt-1 text-sm text-[#A18B7D]">
            Tambahkan informasi warna untuk produk.
        </p>
    </div>

    {{-- INFORMASI PRODUK --}}
    <div class="mb-5 rounded-xl border border-[#EDE2D8] bg-white p-5 shadow-sm">
        <p class="text-xs text-[#A18B7D]">Produk yang dipilih</p>
        <h2 class="mt-1 text-lg font-semibold text-[#765746]">
            {{ $produk->nama_produk }}
        </h2>
        <p class="mt-1 text-xs text-[#8B7567]">
            Kode Produk: {{ $produk->kode_produk }}
        </p>
    </div>

    {{-- FORM --}}
    <div class="rounded-2xl border border-[#EDE2D8] bg-white p-6 shadow-sm">

        <form action="{{ route('warna-produk.store', $produk->id) }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-[#765746]">
                    Nama Warna
                </label>

                <input
                    type="text"
                    name="nama_warna"
                    value="{{ old('nama_warna') }}"
                    placeholder="Contoh: Gold, Silver, Hitam"
                    required
                    class="w-full rounded-lg border border-[#E8D5C4] bg-[#FFFCF9] px-4 py-3 text-sm text-[#5F493D] outline-none transition placeholder:text-[#B9A89C] focus:border-[#8B6B56] focus:ring-2 focus:ring-[#E8D5C4]"
                >

                @error('nama_warna')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-7">
                <label class="mb-2 block text-sm font-medium text-[#765746]">
                    Kode Warna
                    <span class="font-normal text-[#A18B7D]">(Opsional)</span>
                </label>

                <div class="flex items-center gap-3">
                    <input
                        type="color"
                        name="kode_warna"
                        value="{{ old('kode_warna', '#000000') }}"
                        class="h-12 w-16 cursor-pointer rounded-lg border border-[#E8D5C4] bg-[#FFFCF9] p-1"
                    >

                    <p class="text-xs text-[#A18B7D]">
                        Pilih warna menggunakan kotak warna di samping.
                    </p>
                </div>

                @error('kode_warna')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-wrap justify-end gap-3 border-t border-[#F1E8E0] pt-5">
                <a
                    href="{{ route('atribut-produk.show', $produk->id) }}"
                    class="rounded-lg border border-[#E8D5C4] px-5 py-2.5 text-sm font-medium text-[#765746] transition hover:bg-[#FAF5EF]"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-[#8B6B56] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#765746]"
                >
                    Simpan Warna
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
