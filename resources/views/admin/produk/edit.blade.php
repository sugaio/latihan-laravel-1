@extends('layouts.app')

@section('content')
    <h1 class="text-xl font-bold mb-4">Edit Produk</h1>

    <form action="{{ route('produk.update', $produk->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="nama" class="block font-medium">Nama Produk</label>
            <input type="text" name="nama_produk" id="nama" value="{{ old('nama', $produk->nama_produk) }}"
                class="w-full border rounded px-3 py-2 @error('nama') border-red-500 @enderror">
            @error('nama')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="harga" class="block font-medium">Harga</label>
            <input type="number" name="harga" id="harga" value="{{ old('harga', $produk->harga) }}"
                class="w-full border rounded px-3 py-2 @error('harga') border-red-500 @enderror">
            @error('harga')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="stok" class="block font-medium">Stok</label>
            <input type="number" name="stok" id="stok" value="{{ old('stok', $produk->stok) }}"
                class="w-full border rounded px-3 py-2 @error('stok') border-red-500 @enderror">
            @error('stok')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-between">
            <a href="{{ route('produk.index') }}" class="text-gray-600 hover:underline">← Kembali</a>
            <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Update</button>
        </div>
    </form>
@endsection
