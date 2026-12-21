@extends('layouts.app')

@section('title', 'Tambah Berat Produk | STOCKIFY')

@section('content')
<div class="mx-auto max-w-2xl">

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-[#765746]">
            Tambah Berat Produk
        </h1>
        <p class="mt-1 text-xs text-[#A18B7D]">
            Tambahkan informasi berat untuk produk.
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

        <form action="{{ route('berat-produk.store', $produk->id) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="mb-2 block text-xs font-medium text-[#765746]">
                    Nilai Berat
                </label>

                <input
                    type="number"
                    name="nilai_berat"
                    value="{{ old('nilai_berat') }}"
                    step="0.01"
                    min="0.01"
                    placeholder="Contoh: 1.5"
                    required
                    class="w-full rounded-lg border border-[#EAD5DE] bg-[#FFFAFC] px-3.5 py-2.5 text-sm text-[#765746] outline-none transition placeholder:text-[#B9A4AD] focus:border-[#D98EAA] focus:ring-2 focus:ring-[#F8E3EB]"
                >

                @error('nilai_berat')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-xs font-medium text-[#765746]">
                    Satuan Berat
                </label>

                <select
                    name="satuan"
                    required
                    class="w-full rounded-lg border border-[#EAD5DE] bg-[#FFFAFC] px-3.5 py-2.5 text-sm text-[#765746] outline-none transition focus:border-[#D98EAA] focus:ring-2 focus:ring-[#F8E3EB]"
                >
                    <option value="">Pilih satuan</option>
                    <option value="gram" {{ old('satuan') == 'gram' ? 'selected' : '' }}>Gram (g)</option>
                    <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                </select>

                @error('satuan')
                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- TOMBOL --}}
            <div class="flex flex-wrap justify-end gap-2 border-t border-[#F3E6EB] pt-4">
                <a
                    href="{{ route('atribut-produk.show', $produk->id) }}"
                    class="rounded-lg border border-[#EAD5DE] px-4 py-2 text-xs font-medium text-[#9B7183] transition hover:bg-[#FFF4F8]"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="rounded-lg bg-[#C97898] px-4 py-2 text-xs font-medium text-white transition hover:bg-[#B96586]"
                >
                    Simpan Berat
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
