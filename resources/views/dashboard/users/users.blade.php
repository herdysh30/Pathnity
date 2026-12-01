<x-dashboard.layout title="Kelola Users — Pathnity Admin">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Daftar Users</h1>
                <p class="text-xs text-slate-500">Kelola akun pengguna dan admin.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form action="{{ route('admin.user.dashboard') }}" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                           class="rounded-xl border-slate-300 text-sm w-56">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-xs font-semibold">Cari</button>
                </form>
                <a href="{{ route('users.create') }}" class="px-4 py-2 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-xs font-semibold flex items-center">
                    + Tambah User
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Telepon</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $user->full_name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->phone_number ?: '-' }}</td>
                            <td class="px-4 py-3 text-xs">{{ $user->address ?: '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ (int) $user->role === 0 ? 'bg-purple-100 text-purple-800' : 'bg-brand-sky text-brand-navy' }}">
                                    {{ (int) $user->role === 0 ? 'Admin' : 'User' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('users.show', $user->id) }}" class="text-xs font-semibold text-brand-blue hover:underline">Detail</a>
                                <a href="{{ route('users.edit', $user->id) }}" class="text-xs font-semibold text-amber-600 hover:underline">Edit</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Data user kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $users->links() }}</div>
    </div>
</x-dashboard.layout>
