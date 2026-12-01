<x-dashboard.layout title="Edit Organizer — Pathnity Admin">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-bold text-slate-900">Edit Organizer: {{ $organizer->organization_name }}</h1>
            <a href="{{ route('dashboard.organizer.organizer') }}" class="text-sm text-brand-blue hover:underline">&larr; Kembali</a>
        </div>

        <form action="{{ route('organizer.update', $organizer->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Organisasi *</label>
                    <input type="text" name="organization_name" value="{{ old('organization_name', $organizer->organization_name) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Username *</label>
                    <input type="text" name="username" value="{{ old('username', $organizer->username) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $organizer->email) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Telepon *</label>
                    <input type="text" name="phone_number" value="{{ old('phone_number', $organizer->phone_number) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Pengelola *</label>
                    <select name="position" required class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach (['HRD', 'Manager', 'Admin'] as $pos)
                            <option value="{{ $pos }}" {{ old('position', $organizer->position) === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Website</label>
                    <input type="text" name="website" value="{{ old('website', $organizer->website) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">NPWP / Tax ID</label>
                    <input type="text" name="tax_id" value="{{ old('tax_id', $organizer->tax_id) }}" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div class="sm:col-span-2 relative">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat *</label>
                    <input type="text" name="address" value="{{ old('address', $organizer->address) }}" data-location-autocomplete autocomplete="off" required class="w-full rounded-xl border-slate-300 text-sm">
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
                <a href="{{ route('dashboard.organizer.organizer') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-brand-navy text-white text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-dashboard.layout>
