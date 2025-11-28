@extends('layouts.app')

@section('title', 'Tambah Barang Keluar')

@section('content')
<div class="min-h-screen p-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">📤 Tambah Barang Keluar</h2>
            <a href="{{ route('petugas.barang-keluar.index') }}"
               class="bg-gray-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                Kembali
            </a>
        </div>
    </div>

    {{-- Form Wrapper --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <form action="{{ route('petugas.barang-keluar.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="mb-4">
                    <x-input-label for="kode_transaksi" value="Kode Transaksi *" />
                    <x-text-input id="kode_transaksi" name="kode_transaksi" type="text" class="mt-1 block w-full bg-gray-100" :value="old('kode_transaksi', $kodeTransaksi)" required readonly />
                </div>

                <div class="mb-4">
                    <x-input-label for="tanggal_keluar" value="Tanggal Keluar *" />
                    <x-text-input id="tanggal_keluar" name="tanggal_keluar" type="date" class="mt-1 block w-full" :value="old('tanggal_keluar', date('Y-m-d'))" required />
                    <x-input-error :messages="$errors->get('tanggal_keluar')" class="mt-2" />
                </div>

                <div class="mb-4 md:col-span-2">
                    <x-input-label for="item_id" value="Item *" />
                    <select name="item_id" id="item_id" required onchange="updateStokInfo(this)"
                        class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Pilih Item</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}" data-stok="{{ $item->stok }}" data-satuan="{{ $item->satuan }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->kode_item }} - {{ $item->nama_item }} (Stok: {{ $item->stok }} {{ $item->satuan }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('item_id')" class="mt-2" />
                    <p id="stok-info" class="text-sm text-gray-600 mt-1"></p>
                </div>

                <div class="mb-4">
                    <x-input-label for="jumlah" value="Jumlah *" />
                    <x-text-input id="jumlah" name="jumlah" type="number" class="mt-1 block w-full" :value="old('jumlah')" required min="1" />
                    <x-input-error :messages="$errors->get('jumlah')" class="mt-2" />
                </div>

                <div class="mb-4">
                    <x-input-label for="tujuan" value="Tujuan" />
                    <x-text-input id="tujuan" name="tujuan" type="text" class="mt-1 block w-full" :value="old('tujuan')" placeholder="Contoh: Ruang IGD, Poliklinik" />
                    <x-input-error :messages="$errors->get('tujuan')" class="mt-2" />
                </div>

                <div class="mb-6 md:col-span-2">
                    <x-input-label for="keterangan" :value="__('Keterangan')" />
                    <textarea name="keterangan" id="keterangan" rows="3"
                        class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">{{ old('keterangan') }}</textarea>
                    <x-input-error :messages="$errors->get('keterangan')" class="mt-2" />
                </div>
            </div>

            <div class="bg-red-100 border-l-4 border-red-500 p-4 mb-6 text-red-800">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm">
                            Stok item akan otomatis berkurang setelah transaksi disimpan. Pastikan stok mencukupi sebelum menyimpan!
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('petugas.barang-keluar.index') }}">
                    <x-secondary-button type="button">{{ __('Batal') }}</x-secondary-button>
                </a>
                <x-primary-button type="submit">{{ __('Simpan') }}</x-primary-button>
            </div>
        </form>
    </div>
</div>

<script>
function updateStokInfo(select) {
    const selectedOption = select.options[select.selectedIndex];
    const stok = selectedOption.getAttribute('data-stok');
    const satuan = selectedOption.getAttribute('data-satuan');
    const stokInfo = document.getElementById('stok-info');
    
    if (stok && satuan) {
        stokInfo.textContent = `Stok tersedia: ${stok} ${satuan}`;
        document.getElementById('jumlah').setAttribute('max', stok);
    } else {
        stokInfo.textContent = '';
        document.getElementById('jumlah').removeAttribute('max');
    }
}
// Initialize on page load in case of old input
document.addEventListener('DOMContentLoaded', function() {
    const select = document.getElementById('item_id');
    if (select.value) {
        updateStokInfo(select);
    }
});
</script>
@endsection