@php $org = auth('organizer')->user(); @endphp
<x-layout title="Pengaturan Organisasi — Pathnity">
    <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
            <aside class="md:col-span-4 bg-white rounded-2xl shadow-sm border border-slate-200 p-4 space-y-1.5">
                <h2 class="px-3 py-2 text-base font-bold text-slate-900">Pengaturan Organisasi</h2>
                <button type="button" onclick="showTab('profile')" id="profileTab"
                        class="tab-button w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-semibold text-orange-500 hover:bg-slate-50">
                    Profil Perusahaan
                </button>
                <button type="button" onclick="showTab('privacy')" id="privacyTab"
                        class="tab-button w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Keamanan &amp; Password
                </button>
                <div class="pt-2 border-t border-slate-100">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-3.5 py-2.5 rounded-xl text-sm font-semibold text-red-600 hover:bg-red-50">Logout</button>
                    </form>
                </div>
            </aside>

            <div class="md:col-span-8 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                <div id="profile" class="tab-content space-y-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-slate-100">
                        <img src="{{ $org->avatar_url }}" alt="{{ $org->organization_name }}" class="w-16 h-16 rounded-2xl object-cover border border-slate-200">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $org->organization_name }}</h3>
                            <p class="text-sm text-brand-blue">{{ '@' . $org->username }} &bull; {{ $org->position }}</p>
                            <p class="text-xs text-slate-500">{{ $org->address }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div><span class="text-xs text-slate-400 block">Email</span><span class="font-medium">{{ $org->email }}</span></div>
                        <div><span class="text-xs text-slate-400 block">Telepon</span><span class="font-medium">{{ $org->phone_number }}</span></div>
                        <div><span class="text-xs text-slate-400 block">Website</span><span class="font-medium">{{ $org->website ?: '-' }}</span></div>
                        <div><span class="text-xs text-slate-400 block">NPWP / Tax ID</span><span class="font-medium">{{ $org->tax_id ?: '-' }}</span></div>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('organizer.editForm') }}" class="px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-sm font-semibold">
                            Edit Profil Organisasi
                        </a>
                    </div>
                </div>

                <div id="privacy" class="tab-content hidden space-y-4">
                    <h3 class="text-lg font-bold text-slate-900">Keamanan &amp; Password</h3>
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Password Akun Organisasi</p>
                            <p class="text-xs text-slate-500">Perbarui password secara berkala.</p>
                        </div>
                        <a href="{{ route('organizer.changePasswordForm') }}" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-xs font-semibold">Ubah Password</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
