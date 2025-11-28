@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Detail Kategori: {{ $kategori->nama_kategori }}</h2>
            <a href="{{ route('admin.kategoris.index') }}"
               class="bg-gray-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                Kembali
            </a>
        </div>
    </div>

    {{-- Details Card --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Nama Kategori</label>
                <p class="text-gray-900 text-lg">{{ $kategori->nama_kategori }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Jumlah Item</label>
                <p class="text-gray-900 text-lg">{{ $kategori->items->count() }} item</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-gray-600 text-sm font-bold mb-2">Deskripsi</label>
                <p class="text-gray-900">{{ $kategori->deskripsi ?? '-' }}</p>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.kategoris.edit', $kategori) }}">
                <x-primary-button>Edit</x-primary-button>
            </a>
        </div>
    </div>

    {{-- Table of Items --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Daftar Item dalam Kategori</h3>
        
        <div class="overflow-x-auto">
            <table class="min-w-full text-left">
                <thead class="bg-gray-100 border-b-2 border-black">
                    <tr>
                        <th class="px-4 py-3 font-bold text-gray-700">Kode</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Nama Item</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Jenis</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Stok</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Satuan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategori->items as $item)
                    <tr class="border-b border-gray-300 transition-all hover:bg-gray-50 hover:shadow-[3px_3px_0_#000] hover:-translate-y-[1px]">
                        <td class="px-4 py-3 text-gray-900">{{ $item->kode_item }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $item->nama_item }}</td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded-lg border-2 border-black shadow-[2px_2px_0_#000] font-semibold
                                {{ $item->jenis === 'obat' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-900">{{ $item->stok }}</td>
                        <td class="px-4 py-3 text-gray-900">{{ $item->satuan }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-gray-600">
                            Belum ada item dalam kategori ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection