<x-layout title="Dashboard Organizer — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-8">
        <!-- Header & CTA -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Dashboard {{ auth('organizer')->user()->organization_name }}</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola lowongan aktif, pelamar masuk, dan daftar pekerja/relawan Anda.</p>
            </div>
            <a href="{{ route('vacancies.create') }}"
               class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-sm font-semibold shadow-sm transition">
                + Buat Lowongan Baru
            </a>
        </div>

        <!-- KPI Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-xs font-semibold text-slate-500 uppercase">Lowongan Aktif</span>
                <p class="mt-2 text-3xl font-extrabold text-brand-navy">{{ $stats['active_vacancies'] ?? $activeVacancies->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-xs font-semibold text-slate-500 uppercase">Lowongan Nonaktif</span>
                <p class="mt-2 text-3xl font-extrabold text-slate-700">{{ $stats['inactive_vacancies'] ?? $inactiveVacancies->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-xs font-semibold text-slate-500 uppercase">Total Pelamar</span>
                <p class="mt-2 text-3xl font-extrabold text-brand-blue">{{ $stats['total_applicants'] ?? 0 }}</p>
                <a href="{{ route('dashorg.waiting') }}" class="text-xs text-brand-orange font-semibold hover:underline mt-1 inline-block">Lihat Proses &rarr;</a>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <span class="text-xs font-semibold text-slate-500 uppercase">Pekerja / Relawan</span>
                <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $stats['workers_count'] ?? $workers->count() }}</p>
                <a href="{{ route('dashorg.workers') }}" class="text-xs text-brand-blue font-semibold hover:underline mt-1 inline-block">Lihat Semua &rarr;</a>
            </div>
        </div>

        <!-- Active Vacancies Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">Lowongan Aktif</h2>
                <a href="{{ route('dashorg.activeVacancies') }}" class="text-xs font-semibold text-brand-blue hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Kategori / Tipe</th>
                            <th class="px-6 py-3">Gaji</th>
                            <th class="px-6 py-3">Pelamar</th>
                            <th class="px-6 py-3">Kuota</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($activeVacancies as $vacancy)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $vacancy->title }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded bg-brand-sky/60 text-brand-navy text-xs font-medium">{{ $vacancy->category?->name ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">{{ $vacancy->type?->name ?? '-' }}</span>
                                </td>
                                <td class="px-6 py-4">{{ $vacancy->salary ? 'Rp ' . number_format($vacancy->salary, 0, ',', '.') : 'Volunteer' }}</td>
                                <td class="px-6 py-4 font-semibold text-brand-blue">{{ $vacancy->applications_count ?? $vacancy->applications->count() }}</td>
                                <td class="px-6 py-4">{{ $vacancy->numberofworker }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end flex-wrap gap-2">
                                        <a href="{{ route('dashorg.seeApplicants', $vacancy->id) }}"
                                           class="px-3 py-1.5 rounded-lg bg-brand-orange hover:bg-brand-orange-dark text-white text-xs font-semibold">
                                            Pelamar
                                        </a>
                                        <a href="{{ route('vacancies.edit', $vacancy->id) }}"
                                           class="px-3 py-1.5 rounded-lg bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold">
                                            Edit
                                        </a>
                                        <form action="{{ route('vacancies.toggleStatus', $vacancy->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-amber-100 hover:bg-amber-200 text-amber-800 text-xs font-semibold">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                        <form action="{{ route('vacancies.destroy', $vacancy->id) }}" method="POST" onsubmit="return confirm('Hapus lowongan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada lowongan aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inactive Vacancies Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-lg font-bold text-slate-900">Lowongan Nonaktif</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Judul</th>
                            <th class="px-6 py-3">Kategori / Tipe</th>
                            <th class="px-6 py-3">Pelamar</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($inactiveVacancies as $vacancy)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $vacancy->title }}</td>
                                <td class="px-6 py-4">{{ $vacancy->category?->name ?? '-' }} &bull; {{ $vacancy->type?->name ?? '-' }}</td>
                                <td class="px-6 py-4">{{ $vacancy->applications_count ?? $vacancy->applications->count() }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end flex-wrap gap-2">
                                        <a href="{{ route('dashorg.seeApplicants', $vacancy->id) }}"
                                           class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                                            Pelamar
                                        </a>
                                        <form action="{{ route('vacancies.toggleStatus', $vacancy->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                                Aktifkan
                                            </button>
                                        </form>
                                        <form action="{{ route('vacancies.destroy', $vacancy->id) }}" method="POST" onsubmit="return confirm('Hapus lowongan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Tidak ada lowongan nonaktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Workers Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-lg font-bold text-slate-900">Pekerja &amp; Relawan Diterima</h2>
                <a href="{{ route('dashorg.workers') }}" class="text-xs font-semibold text-brand-blue hover:underline">Lihat Semua</a>
            </div>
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
                                <td class="px-6 py-4 space-x-3">
                                    @if ($worker->user)
                                        <a href="{{ route('applicants.profile', $worker->user->id) }}" class="text-brand-blue hover:underline text-xs font-semibold">Profil</a>
                                    @endif
                                    @if ($worker->resume)
                                        <a href="{{ asset('storage/' . $worker->resume) }}" target="_blank" class="text-brand-orange hover:underline text-xs font-semibold">CV</a>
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
    </div>
</x-layout>
