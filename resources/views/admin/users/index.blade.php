@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 bg-white rounded-xl shadow p-6">
            <h2 class="font-semibold mb-4">Daftar Pengguna ({{ $users->count() }})</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                    <tr class="text-left text-slate-500 border-b">
                        <th class="py-2 pr-4">Nama</th>
                        <th class="py-2 pr-4">Email</th>
                        <th class="py-2 pr-4">Peran</th>
                        <th class="py-2 pr-4">Terdaftar</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($users as $user)
                        <tr class="border-b last:border-0">
                            <td class="py-3 pr-4 font-medium">{{ $user->name }}</td>
                            <td class="py-3 pr-4">{{ $user->email }}</td>
                            <td class="py-3 pr-4">
                                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $user->isAdmin() ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 text-slate-500">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="py-3">
                                @unless ($user->is(auth()->user()))
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                          onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-slate-400">Akun Anda</span>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-6 h-fit">
            <h2 class="font-semibold mb-4">Tambah Pengguna</h2>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium mb-1">Nama</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium mb-1">Password (min. 8 karakter)</label>
                    <input id="password" type="password" name="password" required
                           class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label for="role" class="block text-sm font-medium mb-1">Peran</label>
                    <select id="role" name="role" required
                            class="w-full px-3 py-2 rounded-lg border border-slate-300 focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <button type="submit"
                        class="w-full py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold transition">
                    Tambah Pengguna
                </button>
            </form>
        </div>
    </div>
@endsection
