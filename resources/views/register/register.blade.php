<x-layout title="Daftar Akun Pencari Kerja — Pathnity">
    <div class="max-w-2xl mx-auto w-full px-4 py-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Daftar Akun User</h1>
                <p class="text-sm text-slate-500 mt-1">Buat akun pribadi untuk melamar pekerjaan dan program volunteer.</p>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Depan *</label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}" required
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Belakang</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Kelamin *</label>
                        <select name="gender" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                            <option value="">Pilih</option>
                            <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Laki-laki (Male)</option>
                            <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Perempuan (Female)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Lahir *</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}" required
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon *</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number') }}" placeholder="081234567890" required
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                </div>

                <!-- Location Cascading Select -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Provinsi *</label>
                        <select id="province-select" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih Provinsi</option>
                        </select>
                        <input type="hidden" name="province" id="hidden-province" value="{{ old('province') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kota / Kabupaten *</label>
                        <select id="city-select" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih Kota/Kab</option>
                        </select>
                        <input type="hidden" name="regency" id="hidden-city" value="{{ old('regency') }}">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kecamatan *</label>
                        <select id="district-select" required class="w-full rounded-xl border-slate-300 text-sm">
                            <option value="">Pilih Kecamatan</option>
                        </select>
                        <input type="hidden" name="district" id="hidden-district" value="{{ old('district') }}">
                    </div>
                </div>
                <input type="hidden" id="address" value="">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password *</label>
                        <input type="password" name="password" required minlength="8"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password *</label>
                        <input type="password" name="password_confirmation" required minlength="8"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('login') }}" class="text-sm text-brand-blue hover:underline">Sudah punya akun? Login</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white font-semibold text-sm transition">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/fetchLocation.js') }}"></script>
</x-layout>
