@php $user = auth('web')->user(); @endphp
<x-layout title="Pengaturan & Privasi — Pathnity">
    <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            <aside class="md:col-span-4 bg-white rounded-2xl shadow-sm border border-slate-200 p-4 space-y-1.5">
                <h2 class="px-3 py-2 text-base font-bold text-slate-900">Pengaturan &amp; Privasi</h2>
                <button type="button" onclick="showTab('profile')" id="profileTab"
                        class="tab-button w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-semibold text-orange-500 hover:bg-slate-50">
                    Informasi Akun
                </button>
                <button type="button" onclick="showTab('privacy')" id="privacyTab"
                        class="tab-button w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Keamanan &amp; Password
                </button>
                <div class="pt-2 border-t border-slate-100">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50">
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <div class="md:col-span-8 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <div id="profile" class="tab-content space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->full_name }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $user->full_name }}</h3>
                            <p class="text-sm text-brand-blue">{{ $user->headline ?: 'Talent' }}</p>
                            <p class="text-xs text-slate-500">{{ $user->address ?: 'Lokasi belum diatur' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-xs text-slate-400 block">Email</span>
                            <span class="font-medium text-slate-800">{{ $user->email }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Nomor Telepon</span>
                            <span class="font-medium text-slate-800">{{ $user->phone_number ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Tanggal Lahir</span>
                            <span class="font-medium text-slate-800">{{ $user->birth_date?->format('d M Y') ?: '-' }}</span>
                        </div>
                        <div>
                            <span class="text-xs text-slate-400 block">Jenis Kelamin</span>
                            <span class="font-medium text-slate-800">{{ $user->gender ?: '-' }}</span>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <a href="{{ route('user.editSetting') }}"
                           class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white font-semibold text-sm transition">
                            Edit Profil
                        </a>
                    </div>
                </div>

                <div id="privacy" class="tab-content hidden space-y-5">
                    <h3 class="text-lg font-bold text-slate-900">Keamanan &amp; Password</h3>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Password Akun</p>
                            <p class="text-xs text-slate-500">Ganti password secara berkala untuk menjaga keamanan akun.</p>
                        </div>
                        <a href="{{ route('user.changePasswordForm') }}"
                           class="px-4 py-2 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold">
                            Ubah Password
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
