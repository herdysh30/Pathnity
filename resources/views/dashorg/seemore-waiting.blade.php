<x-layout title="Pelamar Menunggu Proses — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <div>
            <a href="{{ route('dashorg.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-orange">&larr; Dashboard Organizer</a>
            <h1 class="text-2xl font-bold text-slate-900 mt-1">Pelamar Dalam Proses (Pending &amp; Interview)</h1>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Nama Pelamar</th>
                            <th class="px-6 py-3">Lowongan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($applicants as $app)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-900">{{ $app->user?->full_name ?? 'N/A' }}</td>
                                <td class="px-6 py-4">{{ $app->vacancy?->title ?? '-' }}</td>
                                <td class="px-6 py-4"><x-badge-status :status="$app->status" /></td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('dashorg.seeApplicants', $app->vacancy_id) }}" class="text-xs font-semibold text-brand-blue hover:underline">
                                        Kelola di Lowongan &rarr;
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-8 text-center text-slate-500">Tidak ada pelamar yang menunggu proses.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $applicants->links() }}</div>
    </div>
</x-layout>
