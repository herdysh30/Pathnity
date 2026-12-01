<x-layout title="Daftar Akun Perusahaan / Organisasi — Pathnity">
    <div class="max-w-2xl mx-auto w-full px-4 py-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Daftar Akun Organizer / Perusahaan</h1>
                <p class="text-sm text-slate-500 mt-1">Daftarkan instansi atau perusahaan Anda untuk mempublikasikan lowongan &amp; merekrut talenta.</p>
            </div>

            <form action="{{ route('register.organizer.store') }}" method="POST" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Perusahaan / Organisasi *</label>
                        <input type="text" name="organization_name" value="{{ old('organization_name') }}" required
                               placeholder="cth. PT. Teknologi Nusantara"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Username Organisasi *</label>
                        <input type="text" name="username" value="{{ old('username') }}" required placeholder="cth. teknologinusantara"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Perusahaan *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required placeholder="hr@perusahaan.com"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Telepon *</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number') }}" required placeholder="081234567890"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jabatan Pengelola *</label>
                        <select name="position" required class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                            <option value="">Pilih Jabatan</option>
                            <option value="Manager" {{ old('position') === 'Manager' ? 'selected' : '' }}>Manager</option>
                            <option value="HRD" {{ old('position') === 'HRD' ? 'selected' : '' }}>HRD</option>
                            <option value="Admin" {{ old('position') === 'Admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Website</label>
                        <input type="text" name="website" value="{{ old('website') }}" placeholder="https://perusahaan.com"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">NPWP / NIK Pengelola</label>
                        <input type="text" name="tax_id" value="{{ old('tax_id') }}" placeholder="Opsional / Identitas legalitas"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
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

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Detail Alamat Kantor *</label>
                    <input type="text" name="address_details" value="{{ old('address_details') }}" required
                           placeholder="Jl. Contoh No. 123"
                           class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                </div>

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
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white font-semibold text-sm transition">
                        Daftarkan Organisasi
                    </button>
                </div>
            </form>
        </div>
    </div>
    <script src="{{ asset('js/fetchLocation.js') }}"></script>
</x-layout>
