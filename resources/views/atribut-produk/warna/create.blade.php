@extends('layouts.app')

@section('title', 'Tambah Warna Produk | STOCKIFY')

@section('content')
<div class="mx-auto max-w-2xl">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-[#765746]">
            Tambah Warna Produk
        </h1>
        <p class="mt-1 text-xs text-[#A18B7D]">
            Tambahkan informasi warna untuk produk.
        </p>
    </div>

    {{-- INFORMASI PRODUK --}}
    <div class="mb-4 rounded-xl border border-[#F0DCE4] bg-white p-4 shadow-sm">
        <p class="text-xs text-[#A18B7D]">Produk yang dipilih</p>

        <h2 class="mt-1 text-base font-semibold text-[#765746]">
            {{ $produk->nama_produk }}
        </h2>

        <p class="mt-1 text-xs text-[#9B8290]">
            Kode Produk: {{ $produk->kode_produk }}
        </p>
    </div>

    {{-- FORM --}}
    <div class="rounded-xl border border-[#F0DCE4] bg-white p-5 shadow-sm">

        <form action="{{ route('warna-produk.store', $produk->id) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="mb-2 block text-xs font-medium text-[#765746]">
                    Nama Warna
                </label>

                <input
                    type="text"
                    name="nama_warna"
                    value="{{ old('nama_warna') }}"
                    placeholder="Contoh: Gold, Silver, Hitam"
                    required
                    class="w-full rounded-lg border border-[#EAD5DE] bg-[#FFFAFC] px-3.5 py-2.5 text-sm text-[#765746] outline-none transition placeholder:text-[#B9A4AD] focus:border-[#D98EAA] focus:ring-2 focus:ring-[#F8E3EB]"
                >

                @error('nama_warna')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-xs font-medium text-[#765746]">
                    Kode Warna
                    <span class="font-normal text-[#A18B7D]">(Opsional)</span>
                </label>

                <div class="flex items-center gap-3">
                    <input
                        type="color"
                        name="kode_warna"
                        value="{{ old('kode_warna', '#000000') }}"
                        class="h-10 w-14 cursor-pointer rounded-lg border border-[#EAD5DE] bg-[#FFFAFC] p-1"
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
            <div class="mt-8 flex justify-end gap-3 border-t border-[#F0E7E0] pt-5"
                style="display: flex !important; visibility: visible !important; opacity: 1 !important;">

                <a href="{{ route('atribut-produk.show', $produk->id) }}"
                style="display: inline-block; background: white; color: #765746; padding: 10px 20px; border: 1px solid #DCCBBE; border-radius: 8px;">
                    Kembali
                </a>

                <button type="submit"
                        style="display: inline-block !important; visibility: visible !important; opacity: 1 !important; background: #765746; color: white; padding: 10px 20px; border-radius: 8px; cursor: pointer;">
                    Simpan Warna
                </button>

            </div>

        </form>
    </div>

</div>
@endsection
