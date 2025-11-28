@extends('layouts.app')

@section('title', 'Edit Item')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Edit Item</h2>
            <a href="{{ route('petugas.items.index') }}"
               class="bg-gray-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                Kembali
            </a>
        </div>
    </div>

    {{-- Form Wrapper --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <form action="{{ route('petugas.items.update', $item) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <x-input-label for="kode_item" value="Kode Item *" />
                    <x-text-input id="kode_item" name="kode_item" type="text" class="mt-1 block w-full" :value="old('kode_item', $item->kode_item)" required />
                    <x-input-error :messages="$errors->get('kode_item')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="nama_item" value="Nama Item *" />
                    <x-text-input id="nama_item" name="nama_item" type="text" class="mt-1 block w-full" :value="old('nama_item', $item->nama_item)" required />
                    <x-input-error :messages="$errors->get('nama_item')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="kategori_id" value="Kategori *" />
                    <select name="kategori_id" id="kategori_id" class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500" required>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id', $item->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('kategori_id')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="jenis" value="Jenis *" />
                    <select name="jenis" id="jenis" class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="obat" {{ old('jenis', $item->jenis) == 'obat' ? 'selected' : '' }}>Obat</option>
                        <option value="alat_medis" {{ old('jenis', $item->jenis) == 'alat_medis' ? 'selected' : '' }}>Alat Medis</option>
                    </select>
                    <x-input-error :messages="$errors->get('jenis')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="satuan" value="Satuan *" />
                    <x-text-input id="satuan" name="satuan" type="text" class="mt-1 block w-full" :value="old('satuan', $item->satuan)" required />
                    <x-input-error :messages="$errors->get('satuan')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="stok_minimal" value="Stok Minimal *" />
                    <x-text-input id="stok_minimal" name="stok_minimal" type="number" class="mt-1 block w-full" :value="old('stok_minimal', $item->stok_minimal)" required min="0" />
                    <x-input-error :messages="$errors->get('stok_minimal')" class="mt-2" />
                </div>
                
                <div class="mb-4">
                    <x-input-label value="Stok Saat Ini" />
                    <x-text-input type="text" class="mt-1 block w-full bg-gray-100" :value="$item->stok . ' ' . $item->satuan" readonly />
                    <p class="text-xs text-gray-500 mt-1">Stok diupdate melalui transaksi barang masuk/keluar</p>
                </div>

                <div class="mb-4">
                    <x-input-label for="tanggal_kadaluarsa" value="Tanggal Kadaluarsa" />
                    <x-text-input id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" type="date" class="mt-1 block w-full" :value="old('tanggal_kadaluarsa', $item->tanggal_kadaluarsa?->format('Y-m-d'))" />
                    <x-input-error :messages="$errors->get('tanggal_kadaluarsa')" class="mt-2" />
                </div>

                <div class="mb-6 md:col-span-2">
                    <x-input-label for="deskripsi" :value="__('Deskripsi')" />
                    <textarea name="deskripsi" id="deskripsi" rows="3"
                        class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $item->deskripsi) }}</textarea>
                    <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                </div>
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('petugas.items.index') }}">
                    <x-secondary-button type="button">{{ __('Batal') }}</x-secondary-button>
                </a>
                <x-primary-button type="submit">{{ __('Update') }}</x-primary-button>
            </div>
        </form>
    </div>
</div>
@endsection