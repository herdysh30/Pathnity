<x-layout title="Karier Saya — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Karier &amp; Lamaran Saya</h1>
            <p class="text-sm text-slate-500 mt-1">Pantau status pekerjaan aktif, proses wawancara, dan riwayat lamaran Anda.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Sidebar Menu -->
            <aside class="lg:col-span-3 bg-white rounded-2xl shadow-sm border border-slate-200 p-4 space-y-1.5">
                <button type="button" onclick="showTab('my-career')" id="my-careerTab"
                        class="tab-button w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold text-brand-orange bg-brand-sky/30 transition">
                    <span>Karier Saya</span>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-white text-brand-navy">{{ $myCareer->count() }}</span>
                </button>
                <button type="button" onclick="showTab('in-progress')" id="in-progressTab"
                        class="tab-button w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    <span>Dalam Proses</span>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-slate-100 text-slate-700">{{ $waiting->count() }}</span>
                </button>
                <button type="button" onclick="showTab('history')" id="historyTab"
                        class="tab-button w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    <span>Riwayat Lamaran</span>
                    <span class="px-2 py-0.5 text-xs rounded-full bg-slate-100 text-slate-700">{{ $history->count() }}</span>
                </button>
            </aside>

            <!-- Content Area -->
            <div class="lg:col-span-9 space-y-6">
                <!-- My Career Tab -->
                <div id="my-career" class="tab-content space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">Karier &amp; Volunteer Aktif</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse ($myCareer as $app)
                            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-bold text-slate-900">{{ $app->vacancy->title }}</h3>
                                        <x-badge-status :status="$app->status" />
                                    </div>
                                    <p class="text-sm font-medium text-brand-blue mt-1">{{ $app->vacancy->organizer?->organization_name }}</p>
                                    <p class="text-xs text-slate-500 mt-1">{{ $app->vacancy->location ?: $app->vacancy->organizer?->address }}</p>
                                    <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                        <span class="px-2.5 py-0.5 rounded-full bg-brand-sky/60 text-brand-navy font-medium">{{ $app->vacancy->type?->name }}</span>
                                        @if ($app->vacancy->salary)
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold">Rp {{ number_format($app->vacancy->salary, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                                    <a href="{{ route('career.detail', $app->id) }}" class="text-sm font-semibold text-brand-blue hover:text-brand-orange">
                                        Lihat Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="md:col-span-2">
                                <x-empty-state title="Belum ada karier aktif" description="Lamaran yang diterima akan muncul di bagian Karier Saya.">
                                    <a href="{{ route('search.vacancies') }}" class="inline-block px-4 py-2 rounded-xl bg-brand-navy text-white text-sm font-semibold">Cari Lowongan</a>
                                </x-empty-state>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- In Progress Tab -->
                <div id="in-progress" class="tab-content hidden space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">Lamaran Dalam Proses</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse ($waiting as $app)
                            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-bold text-slate-900">{{ $app->vacancy->title }}</h3>
                                        <x-badge-status :status="$app->status" />
                                    </div>
                                    <p class="text-sm font-medium text-brand-blue mt-1">{{ $app->vacancy->organizer?->organization_name }}</p>
                                    <p class="text-xs text-slate-500 mt-1">{{ $app->vacancy->location ?: $app->vacancy->organizer?->address }}</p>
                                    <p class="text-xs text-slate-400 mt-2">Dilamar {{ $app->created_at->diffForHumans() }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                                    <a href="{{ route('career.detail', $app->id) }}" class="text-sm font-semibold text-brand-blue hover:text-brand-orange">
                                        Pantau Progres &rarr;
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="md:col-span-2">
                                <x-empty-state title="Tidak ada lamaran aktif" description="Anda belum memiliki lamaran yang sedang diproses." />
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- History Tab -->
                <div id="history" class="tab-content hidden space-y-4">
                    <h2 class="text-lg font-bold text-slate-900">Riwayat Lamaran</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse ($history as $app)
                            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-bold text-slate-900">{{ $app->vacancy->title }}</h3>
                                        <x-badge-status :status="$app->status" />
                                    </div>
                                    <p class="text-sm text-slate-600 mt-1">{{ $app->vacancy->organizer?->organization_name }}</p>
                                    <p class="text-xs text-slate-400 mt-2">Diperbarui {{ $app->updated_at->diffForHumans() }}</p>
                                </div>
                                <div class="mt-4 pt-3 border-t border-slate-100 flex justify-end">
                                    <a href="{{ route('career.detail', $app->id) }}" class="text-sm font-semibold text-slate-600 hover:text-brand-navy">
                                        Detail &rarr;
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="md:col-span-2">
                                <x-empty-state title="Belum ada riwayat lamaran" description="Riwayat lamaran yang selesai atau ditolak akan tampil di sini." />
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
