@extends('layouts.app')

@section('title', 'Edit Warna Produk')

@section('content')
<div class="mx-auto max-w-2xl">

    <div class="mb-6">
        <h1 class="mt-3 text-2xl font-semibold text-[#5F493D]">
            Edit Warna Produk
        </h1>

        <p class="mt-1 text-sm text-[#9A8172]">
            Perbarui informasi warna produk.
        </p>
    </div>

    <div class="mb-5 rounded-xl border border-[#E9DDD2] bg-white p-4">
        <p class="text-xs font-medium uppercase tracking-wide text-[#A18A7B]">
            Produk
        </p>
        <p class="mt-1 font-semibold text-[#5F493D]">
            {{ $warna->produk->nama_produk }}
        </p>
        <p class="mt-1 text-xs text-[#9A8172]">
            Kode: {{ $warna->produk->kode_produk }}
        </p>
    </div>

    <div class="rounded-xl border border-[#E9DDD2] bg-white p-6 shadow-sm">
        <form action="{{ route('warna-produk.update', $warna->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-[#765746]">
                    Nama Warna
                </label>

                <input type="text"
                       name="nama_warna"
                       value="{{ old('nama_warna', $warna->nama_warna) }}"
                       placeholder="Contoh: Gold, Silver, Hitam"
                       required
                       class="w-full rounded-lg border border-[#E2D4C8] bg-[#FFFCF9] px-4 py-3 text-sm text-[#5F493D] outline-none focus:border-[#A47B65] focus:ring-2 focus:ring-[#A47B65]/20">

                @error('nama_warna')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                <label class="mb-2 block text-sm font-medium text-[#765746]">
                    Kode Warna
                </label>

                <div class="flex items-center gap-3">
                    <input type="color"
                           name="kode_warna"
                           value="{{ old('kode_warna', $warna->kode_warna ?: '#000000') }}"
                           class="h-12 w-16 cursor-pointer rounded-lg border border-[#E2D4C8] bg-[#FFFCF9] p-1">

                    <span class="text-xs text-[#9A8172]">
                        Pilih warna sesuai kebutuhan produk.
                    </span>
                </div>

                @error('kode_warna')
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
                    <option value="1" {{ old('aktif', $warna->aktif ? '1' : '0') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ old('aktif', $warna->aktif ? '1' : '0') == '0' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>

                @error('aktif')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-8 flex justify-end gap-3 border-t border-[#F0E7E0] pt-5"
                style="display: flex !important; visibility: visible !important; opacity: 1 !important;">

                <a href="{{ route('atribut-produk.show', $warna->produk_id) }}"
                style="display: inline-block; background: white; color: #765746; padding: 10px 20px; border: 1px solid #DCCBBE; border-radius: 8px;">
                    Kembali
                </a>

                <button type="submit"
                        style="display: inline-block !important; visibility: visible !important; opacity: 1 !important; background: #765746; color: white; padding: 10px 20px; border-radius: 8px; cursor: pointer;">
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>

</div>
@endsection
