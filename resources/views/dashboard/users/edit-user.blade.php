<x-dashboard.layout title="Edit User — Pathnity Admin">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-bold text-slate-900">Edit User: {{ $user->full_name }}</h1>
            <a href="{{ route('admin.user.dashboard') }}" class="text-sm text-brand-blue hover:underline">&larr; Kembali</a>
        </div>

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Depan *</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Belakang</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Role *</label>
                    <select name="role" required class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="2" {{ (string) old('role', $user->role) === '2' ? 'selected' : '' }}>User</option>
                        <option value="0" {{ (string) old('role', $user->role) === '0' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div class="relative">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}" data-location-autocomplete autocomplete="off" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Headline</label>
                    <input type="text" name="headline" value="{{ old('headline', $user->headline) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (opsional)</label>
                    <input type="password" name="password" minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <a href="{{ route('admin.user.dashboard') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-brand-navy text-white text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-dashboard.layout>
