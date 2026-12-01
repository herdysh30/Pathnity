<x-dashboard.layout title="Tambah User — Pathnity Admin">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-bold text-slate-900">Tambah User Baru</h1>
            <a href="{{ route('admin.user.dashboard') }}" class="text-sm text-brand-blue hover:underline">&larr; Kembali</a>
        </div>

        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Depan *</label>
                    <input type="text" name="first_name" value="{{ old('first_name') }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Belakang</label>
                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Role *</label>
                    <select name="role" required class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="2" {{ old('role', '2') == '2' ? 'selected' : '' }}>User</option>
                        <option value="0" {{ old('role') == '0' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                    <select name="gender" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="">Pilih</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number') }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div class="relative">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" name="address" value="{{ old('address') }}" data-location-autocomplete autocomplete="off" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                    <input type="password" name="password" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password *</label>
                    <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-3">
                <a href="{{ route('admin.user.dashboard') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-brand-orange text-white text-sm font-semibold">Simpan User</button>
            </div>
        </form>
    </div>
</x-dashboard.layout>
