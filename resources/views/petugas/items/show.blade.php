@extends('layouts.app')

@section('title', 'Detail Item')

@section('content')
<div class="min-h-screen p-6 space-y-6">
    <!-- Info Item -->
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Detail Item</h2>
            <div class="space-x-2">
                <a href="{{ route('petugas.items.edit', $item) }}">
                     <x-primary-button>Edit</x-primary-button>
                </a>
                <a href="{{ route('petugas.items.index') }}">
                     <x-secondary-button>Kembali</x-secondary-button>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Kode Item</label>
                <p class="text-gray-900 text-lg font-mono">{{ $item->kode_item }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Nama Item</label>
                <p class="text-gray-900 text-lg">{{ $item->nama_item }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Kategori</label>
                <p class="text-gray-900">{{ $item->kategori->nama_kategori }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Jenis</label>
                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                    {{ $item->jenis === 'obat' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                </span>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Stok</label>
                <p class="text-2xl font-bold {{ $item->isStokMinimal() ? 'text-red-600' : 'text-green-600' }}">
                    {{ $item->stok }} {{ $item->satuan }}
                </p>
                @if($item->isStokMinimal())
                    <p class="text-red-500 text-xs">⚠️ Stok minimal: {{ $item->stok_minimal }}</p>
                @endif
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Tanggal Kadaluarsa</label>
                <p class="text-gray-900">
                    @if($item->tanggal_kadaluarsa)
                        {{ $item->tanggal_kadaluarsa->format('d F Y') }}
                        @if($item->isKadaluarsa())
                            <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                ⚠️ Segera Kadaluarsa
                            </span>
                        @endif
                    @else
                        -
                    @endif
                </p>
            </div>
            @if($item->deskripsi)
            <div class="md:col-span-3">
                <label class="block text-gray-600 text-sm font-bold mb-2">Deskripsi</label>
                <p class="text-gray-900">{{ $item->deskripsi }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Riwayat Transaksi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Barang Masuk -->
        <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">📥 Riwayat Barang Masuk (10 Terakhir)</h3>
            <div class="space-y-3">
                @forelse($riwayatMasuk as $bm)
                <div class="flex justify-between items-start p-3 bg-green-50 rounded-lg border-2 border-black shadow-[2px_2px_0_#000]">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $bm->kode_transaksi }}</p>
                        <p class="text-sm text-gray-600">{{ $bm->supplier }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $bm->tanggal_masuk->format('d M Y') }} • {{ $bm->user->name }}</p>
                    </div>
                    <span class="text-green-600 font-bold">+{{ $bm->jumlah }}</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada riwayat barang masuk</p>
                @endforelse
            </div>
        </div>

        <!-- Barang Keluar -->
        <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4">📤 Riwayat Barang Keluar (10 Terakhir)</h3>
            <div class="space-y-3">
                @forelse($riwayatKeluar as $bk)
                <div class="flex justify-between items-start p-3 bg-red-50 rounded-lg border-2 border-black shadow-[2px_2px_0_#000]">
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $bk->kode_transaksi }}</p>
                        <p class="text-sm text-gray-600">{{ $bk->tujuan }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $bk->tanggal_keluar->format('d M Y') }} • {{ $bk->user->name }}</p>
                    </div>
                    <span class="text-red-600 font-bold">-{{ $bk->jumlah }}</span>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">Belum ada riwayat barang keluar</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection