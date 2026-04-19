@extends('layouts.app')

@section('content')
<div class="bg-white rounded shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Buah</h1>
        <a href="{{ route('fruits.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded inline-flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Buah
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700">
                    <th class="py-3 px-4 border-b">No</th>
                    <th class="py-3 px-4 border-b">Nama Buah</th>
                    <th class="py-3 px-4 border-b">Harga</th>
                    <th class="py-3 px-4 border-b">Stok</th>
                    <th class="py-3 px-4 border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fruits as $fruit)
                <tr class="hover:bg-gray-50 border-b">
                    <td class="py-3 px-4">{{ $loop->iteration }}</td>
                    <td class="py-3 px-4 font-semibold">{{ $fruit->name }}</td>
                    <td class="py-3 px-4">Rp {{ number_format($fruit->price, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">
                        @if($fruit->stock > 10)
                            <span class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $fruit->stock }}</span>
                        @else
                            <span class="bg-red-100 text-red-800 text-xs font-medium px-2.5 py-0.5 rounded">{{ $fruit->stock }}</span>
                        @endif
                    </td>
                    <td class="py-3 px-4 text-center">
                        <div class="flex justify-center space-x-2">
                            <a href="{{ route('fruits.show', $fruit->id) }}" class="text-blue-500 hover:text-blue-700">Detail</a>
                            <a href="{{ route('fruits.edit', $fruit->id) }}" class="text-yellow-500 hover:text-yellow-700">Edit</a>
                            <form action="{{ route('fruits.destroy', $fruit->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-6 px-4 text-center text-gray-500">Belum ada data buah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $fruits->links() }}
    </div>
</div>
@endsection
