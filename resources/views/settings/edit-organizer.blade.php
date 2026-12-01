@php $org = auth('organizer')->user(); @endphp
<x-layout title="Edit Organisasi — Pathnity">
    <div class="max-w-2xl mx-auto w-full px-4 py-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Edit Profil Organisasi</h1>
                <a href="{{ route('organizer.setting') }}" class="text-sm text-brand-blue hover:underline">&larr; Kembali</a>
            </div>

            <form action="{{ route('organizer.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Organisasi *</label>
                        <input type="text" name="organization_name" value="{{ old('organization_name', $org->organization_name) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Username *</label>
                        <input type="text" name="username" value="{{ old('username', $org->username) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $org->phone_number) }}" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Pengelola *</label>
                        <select name="position" required class="w-full rounded-xl border-slate-300 text-sm">
                            @foreach (['Manager', 'HRD', 'Admin'] as $pos)
                                <option value="{{ $pos }}" {{ old('position', $org->position) === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Website</label>
                        <input type="text" name="website" value="{{ old('website', $org->website) }}" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NPWP / Tax ID</label>
                        <input type="text" name="tax_id" value="{{ old('tax_id', $org->tax_id) }}" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                        <textarea name="description" rows="3" class="w-full rounded-xl border-slate-300 text-sm">{{ old('description', $org->description) }}</textarea>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <p class="text-xs font-semibold text-slate-700">Alamat Saat Ini: <span class="text-brand-navy">{{ $org->address }}</span></p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <select id="province-select" class="w-full rounded-xl border-slate-300 text-sm"><option value="">Provinsi</option></select>
                        <select id="city-select" class="w-full rounded-xl border-slate-300 text-sm"><option value="">Kota/Kab</option></select>
                        <select id="district-select" class="w-full rounded-xl border-slate-300 text-sm"><option value="">Kecamatan</option></select>
                    </div>
                    <input type="hidden" name="province" id="hidden-province">
                    <input type="hidden" name="regency" id="hidden-city">
                    <input type="hidden" name="district" id="hidden-district">
                    <input type="hidden" id="address">
                    <input type="text" name="address_details" value="{{ old('address_details') }}" placeholder="Detail alamat baru (opsional)" class="w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Logo Organisasi</label>
                    <input type="file" name="logo_organizer" accept="image/*" class="w-full text-xs border border-slate-300 rounded-xl p-2">
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('organizer.setting') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-sm font-semibold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/fetchLocation.js') }}"></script>
</x-layout>
