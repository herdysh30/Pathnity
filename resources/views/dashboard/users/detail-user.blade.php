<x-dashboard.layout title="Detail User — Pathnity Admin">
    <div class="max-w-3xl mx-auto space-y-6">
        <a href="{{ route('admin.user.dashboard') }}" class="text-sm font-semibold text-brand-blue hover:underline">&larr; Kembali ke Daftar Users</a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->full_name }}" class="w-16 h-16 rounded-2xl object-cover border">
                    <div>
                        <h1 class="text-xl font-bold text-slate-900">{{ $user->full_name }}</h1>
                        <p class="text-sm text-slate-500">{{ $user->email }}</p>
                    </div>
                </div>
                <a href="{{ route('users.edit', $user->id) }}" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-xs font-semibold">Edit User</a>
            </div>

            <div class="grid grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-sm">
                <div><span class="text-xs text-slate-400 block">Telepon</span>{{ $user->phone_number ?: '-' }}</div>
                <div><span class="text-xs text-slate-400 block">Lokasi</span>{{ $user->address ?: '-' }}</div>
                <div><span class="text-xs text-slate-400 block">Gender</span>{{ $user->gender ?: '-' }}</div>
                <div><span class="text-xs text-slate-400 block">Auth Provider</span>{{ $user->auth_provider ?: 'Email' }}</div>
            </div>
        </div>
    </div>
</x-dashboard.layout>
