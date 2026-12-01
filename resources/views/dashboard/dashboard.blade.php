<x-dashboard.layout title="Admin Overview — Pathnity">
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Overview</h1>
            <p class="text-sm text-slate-500">Ringkasan data pengguna, perusahaan/instansi, lowongan, dan lamaran di Pathnity.</p>
        </div>

        <!-- KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-semibold text-slate-500">Total Users</span>
                <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $stats['total_users'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-semibold text-slate-500">Organizers</span>
                <p class="text-2xl font-extrabold text-brand-blue mt-1">{{ $stats['total_organizers'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-semibold text-slate-500">Lowongan Aktif</span>
                <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $stats['active_vacancies'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-semibold text-slate-500">Lowongan Nonaktif</span>
                <p class="text-2xl font-extrabold text-slate-600 mt-1">{{ $stats['inactive_vacancies'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-semibold text-slate-500">Total Lamaran</span>
                <p class="text-2xl font-extrabold text-brand-orange mt-1">{{ $stats['total_applications'] }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                <span class="text-xs font-semibold text-slate-500">Artikel Blog</span>
                <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ $stats['total_blogs'] }}</p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-4">Lowongan per Kategori</h2>
                <div id="chart-categories"></div>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h2 class="text-base font-bold text-slate-900 mb-4">Status Lamaran</h2>
                <div id="chart-applications"></div>
            </div>
        </div>

        <!-- Recent Applications -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Lamaran Terbaru</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50">
                        <tr>
                            <th class="px-6 py-3">Pelamar</th>
                            <th class="px-6 py-3">Lowongan</th>
                            <th class="px-6 py-3">Perusahaan</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentApplications as $app)
                            <tr>
                                <td class="px-6 py-3 font-medium text-slate-900">{{ $app->user?->full_name ?? 'N/A' }}</td>
                                <td class="px-6 py-3">{{ $app->vacancy?->title ?? '-' }}</td>
                                <td class="px-6 py-3">{{ $app->vacancy?->organizer?->organization_name ?? '-' }}</td>
                                <td class="px-6 py-3"><x-badge-status :status="$app->status" /></td>
                                <td class="px-6 py-3 text-xs text-slate-400">{{ $app->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-6 text-center text-slate-500">Belum ada lamaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const catNames = @json($vacanciesByCategory->pluck('name'));
            const catCounts = @json($vacanciesByCategory->pluck('vacancies_count'));

            new ApexCharts(document.querySelector('#chart-categories'), {
                chart: { type: 'bar', height: 280, toolbar: { show: false } },
                series: [{ name: 'Lowongan', data: catCounts }],
                xaxis: { categories: catNames },
                colors: ['#0A3981'],
                plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } },
            }).render();

            const statusLabels = @json($applicationsByStatus->keys());
            const statusCounts = @json($applicationsByStatus->values());

            new ApexCharts(document.querySelector('#chart-applications'), {
                chart: { type: 'donut', height: 280 },
                series: statusCounts,
                labels: statusLabels,
                colors: ['#F59E0B', '#1F509A', '#10B981', '#EF4444', '#F43F5E', '#64748B'],
                legend: { position: 'bottom' },
            }).render();
        });
    </script>
</x-dashboard.layout>
