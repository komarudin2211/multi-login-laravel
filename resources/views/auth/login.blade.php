<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-600 via-slate-900 to-slate-800 flex items-center justify-center p-4">
<div class="w-full max-w-md">
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <h1 class="text-2xl font-bold text-slate-800 text-center">{{ config('app.name') }}</h1>
        <p class="text-sm text-slate-500 text-center mt-1 mb-6">Masuk untuk melanjutkan ke dashboard</p>

        @if ($errors->any())
            <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 text-red-700 border border-red-200 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                       placeholder="nama@email.com">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none"
                       placeholder="••••••••">
            </div>
            <button type="submit"
                    class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition">
                Masuk
            </button>
        </form>

        <div class="mt-6 p-4 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600">
            <p class="font-semibold text-slate-700 mb-2">Akun demo:</p>
            <p>Admin: <code class="bg-slate-200 px-1 rounded">admin@example.com</code> / <code class="bg-slate-200 px-1 rounded">password</code></p>
            <p class="mt-1">User: <code class="bg-slate-200 px-1 rounded">user@example.com</code> / <code class="bg-slate-200 px-1 rounded">password</code></p>
        </div>
    </div>
</div>
</body>
</html>
