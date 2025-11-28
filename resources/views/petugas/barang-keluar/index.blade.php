@extends('layouts.app')

@section('title', 'Barang Keluar')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">📤 Data Barang Keluar</h2>
            <a href="{{ route('petugas.barang-keluar.create') }}"
               class="bg-red-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                + Tambah Barang Keluar
            </a>
        </div>
    </div>

    {{-- Table Wrapper --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">

        <!-- Filter -->
        <form method="GET" action="{{ route('petugas.barang-keluar.index') }}" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <x-text-input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode/nama item..." class="w-full mt-7"/>
                </div>
                <div>
                    <p class="block text-gray-700 text-sm font-bold ml-2 mb-2">Dari Tanggal</p>
                    <x-text-input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" placeholder="Tanggal Dari" class="w-full"/>
                </div>
                <div>
                    <p class="block text-gray-700 text-sm font-bold ml-2 mb-2">Sampai Tanggal</p>
                    <x-text-input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" placeholder="Tanggal Sampai" class="w-full"/>
                </div>
                <div>
                    <x-primary-button type="submit" class="w-full mt-6">Filter</x-primary-button>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-left">
                <thead class="bg-gray-100 border-b-2 border-black">
                    <tr>
                        <th class="px-4 py-3 font-bold text-gray-700">Tanggal</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Kode Transaksi</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Item</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Jumlah</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Tujuan</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Petugas</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($barangKeluars as $bk)
                    <tr class="border-b border-gray-300 transition-all hover:bg-gray-50 hover:shadow-[3px_3px_0_#000] hover:-translate-y-[1px]">
                        <td class="px-4 py-3 text-gray-900">{{ $bk->tanggal_keluar->format('d M Y') }}</td>
                        <td class="px-4 py-3 font-mono text-gray-900">{{ $bk->kode_transaksi }}</td>
                        <td class="px-4 py-3 text-gray-900">
                            {{ $bk->item->nama_item }}
                            <span class="block text-xs text-gray-500">{{ $bk->item->kategori->nama_kategori }}</span>
                        </td>
                        <td class="px-4 py-3 text-center font-bold text-red-600">-{{ $bk->jumlah }} {{ $bk->item->satuan }}</td>
                        <td class="px-4 py-3 text-gray-900">{{ $bk->tujuan ?? '-' }}</td>
                        <td class="px-4 py-3 text-gray-900">{{ $bk->user->name }}</td>
                        <td class="px-4 py-3 text-center">
                             <div class="flex justify-center space-x-2">
                                <a href="{{ route('petugas.barang-keluar.show', $bk) }}" class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] transition-all">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <button type="submit"
                                        class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] 
                                               hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] 
                                               text-red-600 transition-all"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-bk-deletion-{{ $bk->id }}')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data barang keluar</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $barangKeluars->links() }}
        </div>
    </div>

    @foreach($barangKeluars as $bk)
        <x-modal name="confirm-bk-deletion-{{ $bk->id }}" focusable>
            <form method="post" action="{{ route('petugas.barang-keluar.destroy', $bk) }}" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Are you sure you want to delete this transaction?') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Once the transaction is deleted, the stock will be reverted. This action cannot be undone.') }}
                </p>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3">
                        {{ __('Delete Transaction') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    @endforeach
</div>
@endsection