@php $user = auth('web')->user(); @endphp
<x-layout title="Edit Profil — Pathnity">
    <div class="max-w-2xl mx-auto w-full px-4 py-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Edit Informasi Profil</h1>
                <a href="{{ route('user.setting') }}" class="text-sm text-brand-blue hover:underline">&larr; Kembali</a>
            </div>

            <form action="{{ route('user.updateProfile') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Depan *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" required
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Belakang</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}"
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Headline / Status</label>
                        <input type="text" name="headline" value="{{ old('headline', $user->headline) }}" placeholder="cth. Fullstack Developer"
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}"
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin</label>
                        <select name="gender" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih</option>
                            <option value="Male" {{ old('gender', $user->gender) === 'Male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <p class="text-xs font-semibold text-slate-700">Alamat Saat Ini: <span class="text-brand-navy">{{ $user->address ?: '-' }}</span></p>
                    <p class="text-[11px] text-slate-500">Isi dropdown di bawah hanya jika ingin mengubah wilayah domisili:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <select id="province-select" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Provinsi</option>
                        </select>
                        <select id="city-select" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Kota/Kab</option>
                        </select>
                        <select id="district-select" class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Kecamatan</option>
                        </select>
                    </div>
                    <input type="hidden" name="province" id="hidden-province">
                    <input type="hidden" name="regency" id="hidden-city">
                    <input type="hidden" name="district" id="hidden-district">
                    <input type="hidden" id="address">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Profil</label>
                        <input type="file" name="profilePicture" accept="image/*" class="w-full text-xs border border-slate-300 rounded-xl p-2">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Sampul</label>
                        <input type="file" name="coverImage" accept="image/*" class="w-full text-xs border border-slate-300 rounded-xl p-2">
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('user.setting') }}" class="px-4 py-2 rounded-xl border text-sm font-medium text-slate-600">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white font-semibold text-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/fetchLocation.js') }}"></script>
</x-layout>
