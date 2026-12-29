@extends('layouts.app')

@section('title', 'Dashboard Penjualan')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-slate-500">Total Transaksi {{ $year }}</p>
            <p class="text-3xl font-bold mt-2">{{ number_format($totalTransactions, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-slate-500">Total Pendapatan {{ $year }}</p>
            <p class="text-2xl font-bold mt-2 text-indigo-600">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-slate-500">Pendapatan Bulan Ini</p>
            <p class="text-2xl font-bold mt-2 text-emerald-600">Rp {{ number_format($currentMonthRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-slate-500">Kategori Terlaris</p>
            <p class="text-2xl font-bold mt-2">{{ $topCategory }}</p>
        </div>
    </div>

    @include('partials.sales-charts', ['monthlyChartType' => 'line'])
@endsection
