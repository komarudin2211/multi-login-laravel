@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
    <div class="max-w-xl bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold mb-4">Update Produk: {{ $product->name }}</h2>
        <form method="POST" action="{{ route('admin.products.update', $product) }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nama Produk</label>
                <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label for="category" class="block text-sm font-medium mb-1">Kategori</label>
                <input id="category" type="text" name="category" value="{{ old('category', $product->category) }}" required
                       list="category-options"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
                <datalist id="category-options">
                    @foreach (\App\Models\Product::distinct()->orderBy('category')->pluck('category') as $category)
                        <option value="{{ $category }}">
                    @endforeach
                </datalist>
            </div>
            <div>
                <label for="price" class="block text-sm font-medium mb-1">Harga (Rp)</label>
                <input id="price" type="number" name="price" value="{{ old('price', (int) $product->price) }}" required min="0" step="1"
                       class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition">
                    Simpan Perubahan
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="px-5 py-2.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-semibold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
