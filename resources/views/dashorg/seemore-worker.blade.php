<x-layout title="Daftar Pekerja & Relawan — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('dashorg.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-orange">&larr; Dashboard Organizer</a>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">Semua Pekerja &amp; Relawan Aktif</h1>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Nama</th>
                            <th class="px-6 py-3">Posisi</th>
                            <th class="px-6 py-3">Telepon</th>
                            <th class="px-6 py-3">Profil &amp; CV</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($workers as $worker)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $worker->user?->full_name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $worker->vacancy?->title ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $worker->user?->phone_number ?? '-' }}</td>
                                <td class="px-6 py-4 space-x-3 text-xs font-semibold">
                                    @if ($worker->user)
                                        <a href="{{ route('applicants.profile', $worker->user->id) }}" class="text-brand-blue hover:underline">Profil</a>
                                    @endif
                                    @if ($worker->resume)
                                        <a href="{{ asset('storage/' . $worker->resume) }}" target="_blank" class="text-brand-orange hover:underline">CV</a>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('dashorg.fireWorker', $worker->id) }}" method="POST" onsubmit="return confirm('Akhiri status pekerja/relawan ini?')">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-600 hover:bg-red-700 text-white text-xs font-semibold">
                                            Akhiri Kerja
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada pekerja/relawan aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $workers->links() }}</div>
    </div>
</x-layout>
