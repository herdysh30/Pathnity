<x-layout title="Ubah Password — Pathnity">
    <div class="max-w-md mx-auto w-full px-4 py-10">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <h1 class="text-xl font-bold text-slate-900">Ubah Password</h1>
            <p class="text-xs text-slate-500 mt-1">Pastikan password baru minimal 8 karakter.</p>

            <form action="{{ route('user.changePassword') }}" method="POST" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                @if (auth('web')->user()->password)
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" required class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru</label>
                    <input type="password" name="new_password" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation" required minlength="8" class="w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <a href="{{ route('user.setting') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-sm font-semibold">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
