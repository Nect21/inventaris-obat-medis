@extends('layouts.app')

@section('title', 'Detail Barang Keluar')

@section('content')
<div class="min-h-screen p-6">
    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">📤 Detail Barang Keluar</h2>
            <a href="{{ route('petugas.barang-keluar.index') }}"
               class="bg-gray-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                Kembali
            </a>
        </div>
    </div>

    {{-- Details Card --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Kode Transaksi</label>
                <p class="text-gray-900 text-lg font-mono">{{ $barangKeluar->kode_transaksi }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Tanggal Keluar</label>
                <p class="text-gray-900 text-lg">{{ $barangKeluar->tanggal_keluar->format('d F Y') }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Item</label>
                <p class="text-gray-900 text-lg">{{ $barangKeluar->item->nama_item }}</p>
                <p class="text-sm text-gray-500">{{ $barangKeluar->item->kode_item }} • {{ $barangKeluar->item->kategori->nama_kategori }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Jumlah</label>
                <p class="text-2xl font-bold text-red-600">
                    -{{ $barangKeluar->jumlah }} {{ $barangKeluar->item->satuan }}
                </p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Tujuan</label>
                <p class="text-gray-900">{{ $barangKeluar->tujuan ?? '-' }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Petugas Input</label>
                <p class="text-gray-900">{{ $barangKeluar->user->name }}</p>
                <p class="text-sm text-gray-500">{{ $barangKeluar->created_at->format('d M Y, H:i') }}</p>
            </div>
            @if($barangKeluar->keterangan)
            <div class="md:col-span-2">
                <label class="block text-gray-600 text-sm font-bold mb-2">Keterangan</label>
                <p class="text-gray-900">{{ $barangKeluar->keterangan }}</p>
            </div>
            @endif
        </div>

        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="bg-red-100 border-l-4 border-red-500 p-4 text-red-800">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm">
                            Stok item <strong>{{ $barangKeluar->item->nama_item }}</strong> telah dikurangi sebanyak {{ $barangKeluar->jumlah }} {{ $barangKeluar->item->satuan }}.
                        </p>
                        <p class="text-sm mt-1">
                            Stok saat ini: <strong>{{ $barangKeluar->item->stok }} {{ $barangKeluar->item->satuan }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection