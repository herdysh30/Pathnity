<x-layout title="Login — Pathnity">
    <div class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="grid grid-cols-1 md:grid-cols-2 bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden w-full max-w-4xl">
            <div class="bg-gradient-to-br from-brand-navy to-brand-blue text-white p-8 sm:p-10 flex flex-col justify-center">
                <img src="{{ asset('img/logo/logo.png') }}" alt="Pathnity" class="w-14 h-14 object-contain mb-6 bg-white/10 rounded-2xl p-2">
                <h1 class="text-3xl font-extrabold tracking-tight">Selamat Datang di Pathnity</h1>
                <p class="mt-3 text-sm text-brand-sky/90 leading-relaxed">
                    Masuk sebagai pencari kerja/relawan atau perusahaan/instansi untuk mengelola lamaran dan lowongan Anda.
                </p>
            </div>

            <div class="p-8 sm:p-10">
                <h2 class="text-2xl font-bold text-slate-900">Login</h2>
                <p class="text-sm text-slate-500 mt-1">Gunakan akun sosial atau email terdaftar Anda.</p>

                <div class="grid grid-cols-2 gap-3 mt-5">
                    <a href="{{ route('redirect', 'google') }}"
                       class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-semibold text-slate-700 transition">
                        <img src="{{ asset('img/google-icon.png') }}" alt="Google" class="w-4 h-4">
                        Google
                    </a>
                    <a href="{{ route('redirect', 'facebook') }}"
                       class="flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-sm font-semibold text-slate-700 transition">
                        <img src="{{ asset('img/facebook-icon.png') }}" alt="Facebook" class="w-4 h-4">
                        Facebook
                    </a>
                </div>

                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-200"></div></div>
                    <div class="relative flex justify-center text-xs uppercase"><span class="bg-white px-3 text-slate-400">atau email</span></div>
                </div>

                @error('loginError')
                    <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-3.5 py-2.5 text-xs font-medium text-red-700">
                        {{ $message }}
                    </div>
                @enderror

                <form action="{{ route('login.authenticate') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                               placeholder="nama@email.com"
                               class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    </div>
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   placeholder="Masukkan password"
                                   class="w-full rounded-xl border-slate-300 text-sm pr-10 focus:ring-brand-blue focus:border-brand-blue">
                            <button type="button" onclick="togglePasswordVisibility('password', this)"
                                    class="absolute inset-y-0 right-3 flex items-center">
                                <img src="{{ asset('img/password/hidden.png') }}" alt="toggle password" class="w-4 h-4 opacity-70">
                            </button>
                        </div>
                    </div>
                    <button type="submit"
                            class="w-full bg-brand-orange hover:bg-brand-orange-dark text-white font-semibold py-2.5 rounded-xl text-sm transition shadow-sm">
                        Masuk
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-3 text-center">
                    <a href="{{ route('register') }}"
                       class="py-2 px-3 rounded-xl border border-brand-blue text-brand-blue hover:bg-brand-sky/30 text-xs font-semibold transition">
                        Daftar Pencari Kerja
                    </a>
                    <a href="{{ route('register.organizer') }}"
                       class="py-2 px-3 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold transition">
                        Daftar Perusahaan / Org
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
