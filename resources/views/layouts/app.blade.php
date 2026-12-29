<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-800">
<div class="min-h-screen">
    <aside class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-slate-200 flex flex-col">
        <div class="px-6 py-5 border-b border-slate-700">
            <p class="text-lg font-bold text-white">{{ config('app.name') }}</p>
            <p class="text-xs text-slate-400 mt-1">Multi Login Dashboard</p>
        </div>
        <nav class="flex-1 px-4 py-4 space-y-1">
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}"
                   class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">
                    Dashboard Admin
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">
                    Kelola Pengguna
                </a>
                <a href="{{ route('admin.products.index') }}"
                   class="block px-4 py-2 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">
                    Kelola Produk
                </a>
            @endif
            <a href="{{ route('dashboard') }}"
               class="block px-4 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800' }}">
                Dashboard Penjualan
            </a>
        </nav>
        <div class="px-6 py-4 border-t border-slate-700">
            <p class="text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
            <p class="text-xs text-slate-400 mb-3">
                <span class="inline-block px-2 py-0.5 rounded-full text-[11px] font-medium {{ auth()->user()->isAdmin() ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300' }}">
                    {{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}
                </span>
            </p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full px-4 py-2 rounded-lg bg-slate-800 hover:bg-red-600 text-sm transition">
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="ml-64 p-8">
        <h1 class="text-2xl font-bold mb-6">@yield('title', 'Dashboard')</h1>

        @if (session('success'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-emerald-100 text-emerald-800 border border-emerald-200">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 text-red-800 border border-red-200">
                {{ session('error') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-100 text-red-800 border border-red-200">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
@stack('scripts')
</body>
</html>
