@extends('layouts.app')

@section('content')
    <div class="p-4">
        <a href="{{ route('produks.create') }}" class="px-4 py-2 bg-blue-500 text-white rounded">Tambah Produk</a>

        @if (session('success'))
            <div class="mt-4 p-2 bg-green-100 text-green-700">{{ session('success') }}</div>
        @endif

        <table class="mt-4 w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Nama</th>
                    <th class="p-2 border">Harga</th>
                    <th class="p-2 border">Stok</th>
                    <th class="p-2 border">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produks as $produk)
                    <tr class="text-center">
                        <td class="p-2 border">{{ $produk->nama }}</td>
                        <td class="p-2 border">{{ $produk->harga }}</td>
                        <td class="p-2 border">{{ $produk->stok }}</td>
                        <td class="p-2 border space-x-2">
                            <a href="{{ route('produks.edit', $produk->id) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('produks.destroy', $produk->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button onclick="return confirm('Hapus data ini?')" class="text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
