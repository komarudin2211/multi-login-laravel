@extends('layouts.app')

@section('title', 'Kelola Produk')

@section('content')
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="font-semibold mb-4">Daftar Produk ({{ $products->count() }})</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                <tr class="text-left text-slate-500 border-b">
                    <th class="py-2 pr-4">Nama Produk</th>
                    <th class="py-2 pr-4">Kategori</th>
                    <th class="py-2 pr-4">Harga</th>
                    <th class="py-2 pr-4">Terakhir Diupdate</th>
                    <th class="py-2">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($products as $product)
                    <tr class="border-b last:border-0">
                        <td class="py-3 pr-4 font-medium">{{ $product->name }}</td>
                        <td class="py-3 pr-4">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">
                                {{ $product->category }}
                            </span>
                        </td>
                        <td class="py-3 pr-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="py-3 pr-4 text-slate-500">{{ $product->updated_at->format('d M Y H:i') }}</td>
                        <td class="py-3">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-indigo-600 hover:underline">Edit</a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
