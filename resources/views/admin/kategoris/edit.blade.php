@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Edit Kategori</h2>
            <a href="{{ route('admin.kategoris.index') }}"
               class="bg-gray-500 text-white font-bold py-2 px-4 rounded-lg border-2 border-black 
                      shadow-[3px_3px_0_#000] hover:translate-x-[2px] hover:translate-y-[2px] 
                      hover:shadow-[1px_1px_0_#000] transition-all">
                Kembali
            </a>
        </div>
    </div>

    {{-- Form Wrapper --}}
    <div class="bg-white rounded-xl border-2 border-black shadow-[4px_4px_0_#000] p-6">

        <form action="{{ route('admin.kategoris.update', $kategori) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <x-input-label for="nama_kategori" :value="__('Nama Kategori')" />
                <x-text-input id="nama_kategori" name="nama_kategori" type="text" class="mt-1 block w-full" :value="old('nama_kategori', $kategori->nama_kategori)" required autofocus />
                <x-input-error class="mt-2" :messages="$errors->get('nama_kategori')" />
            </div>

            <div class="mb-6">
                <x-input-label for="deskripsi" :value="__('Deskripsi')" />
                <textarea name="deskripsi" id="deskripsi" rows="4"
                    class="block w-full mt-1 rounded-xl border-2 border-black text-[#111] bg-white focus:ring-blue-500 focus:border-blue-500">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('deskripsi')" />
            </div>

            <div class="flex items-center justify-end gap-4">
                <a href="{{ route('admin.kategoris.index') }}">
                    <x-secondary-button type="button">{{ __('Batal') }}</x-secondary-button>
                </a>
                <x-primary-button type="submit">{{ __('Update') }}</x-primary-button>
            </div>
        </form>
    </div>
</div>
@endsection