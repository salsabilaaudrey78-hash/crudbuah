@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Data Buah: {{ $fruit->name }}</h1>
        <a href="{{ route('fruits.index') }}" class="text-blue-500 hover:underline">&larr; Kembali</a>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('fruits.update', $fruit->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-bold mb-2">Nama Buah</label>
            <input type="text" name="name" id="name" value="{{ old('name', $fruit->name) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500" required>
        </div>

        <div class="mb-4 flex space-x-4">
            <div class="w-1/2">
                <label for="price" class="block text-gray-700 font-bold mb-2">Harga (Rp)</label>
                <input type="number" name="price" id="price" value="{{ old('price', $fruit->price) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500" required>
            </div>
            <div class="w-1/2">
                <label for="stock" class="block text-gray-700 font-bold mb-2">Stok</label>
                <input type="number" name="stock" id="stock" value="{{ old('stock', $fruit->stock) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500" required>
            </div>
        </div>

        <div class="mb-6">
            <label for="description" class="block text-gray-700 font-bold mb-2">Deskripsi (Opsional)</label>
            <textarea name="description" id="description" rows="4" class="w-full border rounded px-3 py-2 focus:outline-none focus:border-green-500 focus:ring-1 focus:ring-green-500">{{ old('description', $fruit->description) }}</textarea>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-6 rounded">
                Update Data
            </button>
        </div>
    </form>
</div>
@endsection
