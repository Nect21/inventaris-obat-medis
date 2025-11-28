@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="min-h-screen bg-indigo-50 p-6 space-y-8">

    {{-- Header --}}
    <div class="bg-green-500 text-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000]">
        <h2 class="text-2xl font-bold">Dashboard Inventaris Obat & Alat Medis</h2>
        <p class="mt-1 opacity-90">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>

    {{-- Developer Card --}}
    <div class="bg-teal-500 text-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000]">
        <h3 class="text-lg font-semibold mb-3">This System Made by</h3>
        <ul class="space-y-1">
            <li>Andrean Fahrizi (231011403252)</li>
            <li>Bimasena Adha Duanda (231011403599)</li>
            <li>Rizky Maulana Fauzy (231011400001)</li>
        </ul>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        @php
            $card = "bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000]";
            $iconWrap = "rounded-lg p-3 border-2 border-black shadow-[3px_3px_0_#000]";
        @endphp

        {{-- Total Item --}}
        <div class="{{ $card }}">
            <div class="flex items-center">
                <div class="{{ $iconWrap }} bg-orange-500">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Item</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalItems }}</p>
                </div>
            </div>
        </div>

        {{-- Total Stok --}}
        <div class="{{ $card }}">
            <div class="flex items-center">
                <div class="{{ $iconWrap }} bg-green-500">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586l5.414 5.414V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total Stok</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalStok) }}</p>
                </div>
            </div>
        </div>

        {{-- Kadaluarsa --}}
        <div class="{{ $card }}">
            <div class="flex items-center">
                <div class="{{ $iconWrap }} bg-cyan-500">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Segera Kadaluarsa</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $itemKadaluarsa }}</p>
                </div>
            </div>
        </div>

        {{-- Stok Minimal --}}
        <div class="{{ $card }}">
            <div class="flex items-center">
                <div class="{{ $iconWrap }} bg-red-500">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Stok Minimal</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stokMinimal }}</p>
                </div>
            </div>
        </div>

    </div>

    {{-- Alerts Section --}}
    @if($itemsKadaluarsa->count() > 0 || $itemsStokMinimal->count() > 0)
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Kadaluarsa --}}
        @if($itemsKadaluarsa->count() > 0)
        <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
            <h3 class="text-lg font-semibold text-yellow-600 mb-4">⚠ Item Segera Kadaluarsa</h3>
            @foreach($itemsKadaluarsa as $item)
                <div class="p-3 mb-2 border-2 border-black rounded-lg bg-yellow-50 shadow-[3px_3px_0_#000] flex justify-between">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $item->nama_item }}</p>
                        <p class="text-sm text-gray-600">{{ $item->kategori->nama_kategori }}</p>
                    </div>
                    <p class="text-sm font-semibold text-yellow-700">{{ $item->tanggal_kadaluarsa->format('d M Y') }}</p>
                </div>
            @endforeach
        </div>
        @endif

        {{-- stok minimal --}}
        @if($itemsStokMinimal->count() > 0)
        <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
            <h3 class="text-lg font-semibold text-red-600 mb-4">🚨 Item Stok Minimal</h3>
            @foreach($itemsStokMinimal as $item)
                <div class="p-3 mb-2 border-2 border-black rounded-lg bg-red-50 shadow-[3px_3px_0_#000] flex justify-between">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $item->nama_item }}</p>
                        <p class="text-sm text-gray-600">{{ $item->kategori->nama_kategori }}</p>
                    </div>
                    <p class="text-sm font-semibold text-red-700">Stok: {{ $item->stok }}</p>
                </div>
            @endforeach
        </div>
        @endif

    </div>
    @endif

    {{-- Recent Transaction --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- Barang Masuk --}}
        <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000]">
            <h3 class="text-lg font-semibold mb-4">📥 Barang Masuk Terbaru</h3>
            @forelse($recentMasuk as $bm)
                <div class="p-3 mb-2 border-2 border-black bg-green-50 rounded-lg shadow-[3px_3px_0_#000] flex justify-between">
                    <div>
                        <p class="font-semibold">{{ $bm->item->nama_item }}</p>
                        <p class="text-sm text-gray-600">{{ $bm->supplier }}</p>
                        <p class="text-xs text-gray-500">{{ $bm->tanggal_masuk->format('d M Y') }} • {{ $bm->user->name }}</p>
                    </div>
                    <span class="text-green-700 font-bold">+{{ $bm->jumlah }}</span>
                </div>
            @empty
                <p class="text-gray-500 text-center py-4">Belum ada transaksi</p>
            @endforelse
            <a class="text-blue-600 text-center block mt-3" 
               href="{{ route('petugas.barang-masuk.index') }}">
               Lihat Semua →
            </a>
        </div>

        {{-- Barang Keluar --}}
        <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000]">
            <h3 class="text-lg font-semibold mb-4">📤 Barang Keluar Terbaru</h3>
            @forelse($recentKeluar as $bk)
                <div class="p-3 mb-2 border-2 border-black bg-red-50 rounded-lg shadow-[3px_3px_0_#000] flex justify-between">
                    <div>
                        <p class="font-semibold">{{ $bk->item->nama_item }}</p>
                        <p class="text-sm text-gray-600">{{ $bk->tujuan }}</p>
                        <p class="text-xs text-gray-500">{{ $bk->tanggal_keluar->format('d M Y') }} • {{ $bk->user->name }}</p>
                    </div>
                    <span class="text-red-700 font-bold">-{{ $bk->jumlah }}</span>
                </div>
            @empty 
                <p class="text-gray-500 text-center py-4">Belum ada transaksi</p>
            @endforelse
            <a class="text-blue-600 text-center block mt-3" 
               href="{{ route('petugas.barang-keluar.index') }}">
               Lihat Semua →
            </a>
        </div>

    </div>

</div>
@endsection
