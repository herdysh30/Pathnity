<x-layout title="Lengkapi Profil Anda — Pathnity">
    <div class="max-w-2xl mx-auto w-full px-4 py-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <h1 class="text-2xl font-bold text-slate-900">Lengkapi Data Diri Anda</h1>
            <p class="text-sm text-slate-500 mt-1">Satu langkah lagi sebelum mulai melamar pekerjaan di Pathnity.</p>

            <form action="{{ route('register.complete') }}" method="POST" class="mt-6 space-y-5">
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
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
                        <select name="gender" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="Male" {{ old('gender', $user->gender) === 'Male' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Female" {{ old('gender', $user->gender) === 'Female' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" required
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon *</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Provinsi *</label>
                        <select id="province-select" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="province" id="hidden-province">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kota / Kabupaten *</label>
                        <select id="city-select" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih Kota/Kab</option>
                        </select>
                        <input type="hidden" name="regency" id="hidden-city">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kecamatan *</label>
                        <select id="district-select" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        <input type="hidden" name="district" id="hidden-district">
                    </div>
                </div>
                <input type="hidden" id="address">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Buat Password *</label>
                        <input type="password" name="password" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white font-semibold text-sm">
                        Simpan &amp; Lanjutkan
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/fetchLocation.js') }}"></script>
</x-layout>
