@extends('layouts.app')

@section('title', 'Tambah Barang Masuk')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">📥 Tambah Barang Masuk</h2>
            <a href="{{ route('petugas.barang-masuk.index') }}"
               class="bg-gray-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                Kembali
            </a>
        </div>
    </div>

    {{-- Form Wrapper --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <form action="{{ route('petugas.barang-masuk.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <x-input-label for="kode_transaksi" value="Kode Transaksi *" />
                    <x-text-input id="kode_transaksi" name="kode_transaksi" type="text" class="mt-1 block w-full bg-gray-100" :value="old('kode_transaksi', $kodeTransaksi)" required readonly />
                </div>

                <div class="mb-4">
                    <x-input-label for="tanggal_masuk" value="Tanggal Masuk *" />
                    <x-text-input id="tanggal_masuk" name="tanggal_masuk" type="date" class="mt-1 block w-full" :value="old('tanggal_masuk', date('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('tanggal_masuk')" class="mt-2" />
                </div>

                <div class="mb-4 md:col-span-2">
                    <x-input-label for="item_id" value="Item *" />
                    <select name="item_id" id="item_id" class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="">Pilih Item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_item }} - {{ $item->nama_item }} (Stok: {{ $item->stok }} {{ $item->satuan }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="jumlah" value="Jumlah *" />
                    <x-text-input id="jumlah" name="jumlah" type="number" class="mt-1 block w-full" :value="old('jumlah')" required min="1" />
                    <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="supplier" value="Supplier" />
                    <x-text-input id="supplier" name="supplier" type="text" class="mt-1 block w-full" :value="old('supplier')" placeholder="Nama supplier/pemasok" />
                    <x-input-error :messages="$errors->get('supplier')" class="mt-2" />
                </div>

                <div class="mb-6 md:col-span-2">
                    <x-input-label for="keterangan" :value="__('Keterangan')" />
                    <textarea name="keterangan" id="keterangan" rows="3"
                        class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">{{ old('keterangan') }}</textarea>
                    <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                </div>
            </div>

            <div class="bg-blue-100 border-l-4 border-blue-500 p-4 mb-6 text-blue-800">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm">
                            Stok item akan otomatis bertambah setelah transaksi disimpan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('petugas.barang-masuk.index') }}">
                    <x-secondary-button type="button">{{ __('Batal') }}</x-secondary-button>
                </a>
                <x-primary-button type="submit">{{ __('Simpan') }}</x-primary-button>
            </div>
        </form>
    </div>
</div>
@endsection