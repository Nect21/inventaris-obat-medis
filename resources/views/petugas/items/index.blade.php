@extends('layouts.app')

@section('title', 'Data Item')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Data Item Obat & Alat Medis</h2>
            <a href="{{ route('petugas.items.create') }}"
               class="bg-blue-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                + Tambah Item
            </a>
        </div>
    </div>

    {{-- Table Wrapper --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">

        <!-- Filter -->
        <form method="GET" action="{{ route('petugas.items.index') }}" class="mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <x-text-input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/kode item..." class="w-full"/>
                </div>

                <div>
                    <select name="kategori_id" class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <select name="jenis" class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Jenis</option>
                        <option value="obat" {{ request('jenis') == 'obat' ? 'selected' : '' }}>Obat</option>
                        <option value="alat_medis" {{ request('jenis') == 'alat_medis' ? 'selected' : '' }}>Alat Medis</option>
                    </select>
                </div>

                <div>
                    <x-primary-button type="submit" class="w-full">Filter</x-primary-button>
                </div>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full text-left">
                <thead class="bg-gray-100 border-b-2 border-black">
                    <tr>
                        <th class="px-4 py-3 font-bold text-gray-700">Kode</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Nama Item</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Kategori</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Jenis</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Stok</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Satuan</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($items as $item)
                    <tr class="border-b border-gray-300 transition-all hover:bg-gray-50 hover:shadow-[3px_3px_0_#000] hover:-translate-y-[1px] {{ $item->isStokMinimal() ? 'bg-red-50' : '' }}">
                        <td class="px-4 py-3 text-gray-900">{{ $item->kode_item }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-900">
                            {{ $item->nama_item }}
                            @if($item->isKadaluarsa())
                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                    ⚠️ Segera Kadaluarsa
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-900">{{ $item->kategori->nama_kategori }}</td>
                        <td class="px-4 py-3">
                             <span class="px-3 py-1 rounded-lg border-2 border-black shadow-[2px_2px_0_#000] font-semibold
                                {{ $item->jenis === 'obat' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ ucfirst(str_replace('_', ' ', $item->jenis)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="text-sm font-bold {{ $item->isStokMinimal() ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $item->stok }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-900">{{ $item->satuan }}</td>
                        <td class="px-4 py-3 text-center">
                           <div class="flex justify-center space-x-2">
                                <a href="{{ route('petugas.items.show', $item) }}" class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] transition-all">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('petugas.items.edit', $item) }}" class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] transition-all">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                 <button type="submit"
                                        class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] 
                                               hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] 
                                               text-red-600 transition-all"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-item-deletion-{{ $item->id }}')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">Tidak ada data item</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $items->links() }}
        </div>
    </div>

    @foreach($items as $item)
        <x-modal name="confirm-item-deletion-{{ $item->id }}" focusable>
            <form method="post" action="{{ route('petugas.items.destroy', $item) }}" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Are you sure you want to delete this item?') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Once the item is deleted, all of its resources and data will be permanently deleted.') }}
                </p>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3">
                        {{ __('Delete Item') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    @endforeach
</div>
@endsection