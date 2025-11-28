@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="min-h-screen p-6">

    {{-- Header --}}
    <div class="bg-white p-6 rounded-xl border-2 border-black shadow-[4px_4px_0_#000] mb-6">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-900">Detail User: {{ $user->name }}</h2>
            <a href="{{ route('admin.users.index') }}"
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
                <label class="block text-gray-600 text-sm font-bold mb-2">Nama</label>
                <p class="text-gray-900 text-lg">{{ $user->name }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Email</label>
                <p class="text-gray-900 text-lg">{{ $user->email }}</p>
            </div>
            <div>
                <label class="block text-gray-600 text-sm font-bold mb-2">Role</label>
                <p class="text-gray-900 text-lg">
                    <span class="px-3 py-1 rounded-lg border-2 border-black shadow-[2px_2px_0_#000] font-semibold
                        {{ $user->role === 'admin' ? 'bg-green-100 text-green-800' : 'bg-indigo-100 text-indigo-800' }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </p>
            </div>
        </div>
        <div class="mt-6 flex justify-end">
            <a href="{{ route('admin.users.edit', $user->id) }}">
                <x-primary-button>Edit</x-primary-button>
            </a>
        </div>
    </div>
</div>
@endsection