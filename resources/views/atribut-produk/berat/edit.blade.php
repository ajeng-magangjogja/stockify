@extends('layouts.app')

@section('title', 'Edit Berat Produk')

@section('content')
<div class="mx-auto max-w-2xl">

    <div class="mb-6">
        <a href="{{ route('atribut-produk.show', $berat->produk_id) }}"
           class="text-sm font-medium text-[#765746] hover:text-[#A47B65]">
            ← Kembali ke Atribut Produk
        </a>

        <h1 class="mt-3 text-2xl font-semibold text-[#5F493D]">
            Edit Berat Produk
        </h1>

        <p class="mt-1 text-sm text-[#9A8172]">
            Perbarui informasi berat produk.
        </p>
    </div>

    <div class="mb-5 rounded-xl border border-[#E9DDD2] bg-white p-4">
        <p class="text-xs font-medium uppercase tracking-wide text-[#A18A7B]">
            Produk
        </p>
        <p class="mt-1 font-semibold text-[#5F493D]">
            {{ $berat->produk->nama_produk }}
        </p>
        <p class="mt-1 text-xs text-[#9A8172]">
            Kode: {{ $berat->produk->kode_produk }}
        </p>
    </div>

    <div class="rounded-xl border border-[#E9DDD2] bg-white p-6 shadow-sm">
        <form action="{{ route('berat-produk.update', $berat->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-[#765746]">
                    Nilai Berat
                </label>

                <input type="number"
                       name="nilai_berat"
                       step="0.01"
                       min="0.01"
                       value="{{ old('nilai_berat', $berat->nilai_berat) }}"
                       placeholder="Contoh: 2 atau 1.5"
                       required
                       class="w-full rounded-lg border border-[#E2D4C8] bg-[#FFFCF9] px-4 py-3 text-sm text-[#5F493D] outline-none focus:border-[#A47B65] focus:ring-2 focus:ring-[#A47B65]/20">

                @error('nilai_berat')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-[#765746]">
                    Satuan
                </label>

                <select name="satuan"
                        required
                        class="w-full rounded-lg border border-[#E2D4C8] bg-[#FFFCF9] px-4 py-3 text-sm text-[#5F493D] outline-none focus:border-[#A47B65] focus:ring-2 focus:ring-[#A47B65]/20">
                    <option value="gram" {{ old('satuan', $berat->satuan) == 'gram' ? 'selected' : '' }}>
                        Gram
                    </option>
                    <option value="kg" {{ old('satuan', $berat->satuan) == 'kg' ? 'selected' : '' }}>
                        Kilogram (kg)
                    </option>
                </select>

                @error('satuan')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="mb-2 block text-sm font-medium text-[#765746]">
                    Status
                </label>

                <select name="aktif"
                        required
                        class="w-full rounded-lg border border-[#E2D4C8] bg-[#FFFCF9] px-4 py-3 text-sm text-[#5F493D] outline-none focus:border-[#A47B65] focus:ring-2 focus:ring-[#A47B65]/20">
                    <option value="1" {{ old('aktif', $berat->aktif ? '1' : '0') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ old('aktif', $berat->aktif ? '1' : '0') == '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>

                @error('aktif')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 border-t border-[#F0E7E0] pt-5">
                <a href="{{ route('atribut-produk.show', $berat->produk_id) }}"
                   class="rounded-lg border border-[#DCCBBE] px-5 py-2.5 text-sm font-medium text-[#765746] hover:bg-[#FAF5EF]">
                    Kembali
                </a>

                <button type="submit"
                        class="rounded-lg bg-[#765746] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#5F493D]">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
