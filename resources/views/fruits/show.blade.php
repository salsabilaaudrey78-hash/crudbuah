@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Detail Buah: {{ $fruit->name }}</h1>
        <a href="{{ route('fruits.index') }}" class="text-blue-500 hover:underline">&larr; Kembali</a>
    </div>

    <div class="mb-6 border-t border-gray-200 pt-4">
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-gray-600 font-bold">Nama Buah</div>
            <div class="col-span-2 text-gray-800">{{ $fruit->name }}</div>
        </div>
        
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-gray-600 font-bold">Harga</div>
            <div class="col-span-2 text-gray-800">Rp {{ number_format($fruit->price, 0, ',', '.') }}</div>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-gray-600 font-bold">Stok</div>
            <div class="col-span-2 text-gray-800">
                {{ $fruit->stock }}
                @if($fruit->stock > 10)
                    <span class="ml-2 bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">Tersedia</span>
                @else
                    <span class="ml-2 bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">Menipis</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-gray-600 font-bold">Deskripsi</div>
            <div class="col-span-2 text-gray-800">
                {{ $fruit->description ?: 'Tidak ada deskripsi.' }}
            </div>
        </div>
        
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="text-gray-600 font-bold">Ditambahkan Pada</div>
            <div class="col-span-2 text-gray-800">{{ $fruit->created_at->format('d M Y H:i') }}</div>
        </div>
    </div>

    <div class="flex space-x-3">
        <a href="{{ route('fruits.edit', $fruit->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded">
            Edit
        </a>
        <form action="{{ route('fruits.destroy', $fruit->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-6 rounded">
                Hapus
            </button>
        </form>
    </div>
</div>
@endsection
