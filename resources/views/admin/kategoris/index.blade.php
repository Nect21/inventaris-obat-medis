@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Kelola Kategori</h2>

            <a href="{{ route('admin.kategoris.create') }}"
               class="bg-blue-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                + Tambah Kategori
            </a>
        </div>
    </div>

    {{-- Table Wrapper --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">

        <div class="overflow-x-auto">
            <table class="min-w-full text-left">

                {{-- Table Head --}}
                <thead class="bg-gray-100 border-b-2 border-black">
                    <tr>
                        <th class="px-4 py-3 font-bold text-gray-700">No</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Nama Kategori</th>
                        <th class="px-4 py-3 font-bold text-gray-700">Deskripsi</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Jumlah Item</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Aksi</th>
                    </tr>
                </thead>

                {{-- Table Body --}}
                <tbody>
                    @forelse($kategoris as $index => $kategori)
                    <tr class="border-b border-gray-300 transition-all hover:bg-gray-50 hover:shadow-[3px_3px_0_#000] hover:-translate-y-[1px]">

                        <td class="px-4 py-3 font-semibold text-gray-900">
                            {{ $kategoris->firstItem() + $index }}
                        </td>

                        <td class="px-4 py-3 font-semibold text-gray-900">
                            {{ $kategori->nama_kategori }}
                        </td>

                        <td class="px-4 py-3 text-gray-700">
                            {{ Str::limit($kategori->deskripsi, 50) }}
                        </td>

                        <td class="px-4 py-3 text-center">
                            <span class="px-3 py-1 rounded-lg bg-blue-100 border-2 border-black 
                                         shadow-[2px_2px_0_#000] font-semibold text-blue-700">
                                {{ $kategori->items_count }}
                            </span>
                        </td>

                        <td class="px-4 py-3 text-center">
                            <div class="flex justify-center space-x-2">

                                {{-- Lihat --}}
                                <a href="{{ route('admin.kategoris.show', $kategori) }}"
                                   class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] 
                                          hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] transition-all">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 
                                                 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                </a>

                                {{-- Edit --}}
                                <a href="{{ route('admin.kategoris.edit', $kategori) }}"
                                   class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] 
                                          hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] transition-all">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414
                                                 a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>

                                {{-- Hapus --}}
                                <button type="submit"
                                        class="p-2 border-2 border-black rounded-lg shadow-[2px_2px_0_#000] 
                                               hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#000] 
                                               text-red-600 transition-all"
                                        x-data=""
                                        x-on:click.prevent="$dispatch('open-modal', 'confirm-kategori-deletion-{{ $kategori->id }}')">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 
                                                 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty

                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-gray-600">
                            Tidak ada data kategori
                        </td>
                    </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="mt-4">
            {{ $kategoris->links() }}
        </div>

    </div>

    @foreach($kategoris as $kategori)
        <x-modal name="confirm-kategori-deletion-{{ $kategori->id }}" focusable>
            <form method="post" action="{{ route('admin.kategoris.destroy', $kategori) }}" class="p-6">
                @csrf
                @method('delete')

                <h2 class="text-lg font-medium text-gray-900">
                    {{ __('Are you sure you want to delete this category?') }}
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    {{ __('Once the category is deleted, all of its resources and data will be permanently deleted.') }}
                </p>

                <div class="mt-6 flex justify-end">
                    <x-secondary-button x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-secondary-button>

                    <x-danger-button class="ms-3">
                        {{ __('Delete Category') }}
                    </x-danger-button>
                </div>
            </form>
        </x-modal>
    @endforeach

</div>
@endsection