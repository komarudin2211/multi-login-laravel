@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-sm text-slate-500">Total Pengguna</p>
            <p class="text-3xl font-bold mt-2">{{ number_format($totalUsers, 0, ',', '.') }}</p>
        </div>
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
    </div>

    @include('partials.sales-charts', ['monthlyChartType' => 'bar'])

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold mb-4">Distribusi Peran Pengguna</h2>
            <div class="max-w-xs mx-auto">
                <canvas id="roleChart" height="220"></canvas>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow p-6 flex flex-col justify-center">
            <h2 class="font-semibold mb-2">Kelola Pengguna</h2>
            <p class="text-sm text-slate-500 mb-4">Tambah, lihat, dan hapus akun admin maupun user biasa.</p>
            <a href="{{ route('admin.users.index') }}"
               class="inline-block self-start px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                Buka Kelola Pengguna
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    new Chart(document.getElementById('roleChart'), {
        type: 'pie',
        data: {
            labels: ['Admin', 'User'],
            datasets: [{
                data: @json([$roleCounts['admin'], $roleCounts['user']]),
                backgroundColor: ['#f59e0b', '#10b981'],
            }],
        },
    });
</script>
@endpush
