<x-layout title="Cari Lowongan & Volunteer — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        <!-- Filter Bar -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-5 mb-6">
            <form method="GET" action="{{ route('search.vacancies') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-3">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kata Kunci</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Posisi atau perusahaan..."
                           class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                </div>

                <div class="md:col-span-3 relative">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Lokasi</label>
                    <input type="text" name="location" value="{{ request('location') }}"
                           data-location-autocomplete autocomplete="off" placeholder="Kota atau provinsi..."
                           class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                    <select name="category" class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) request('category') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Tipe</label>
                    <select name="type" class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                        <option value="">Semua Tipe</option>
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}" {{ (string) request('type') === (string) $type->id ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex items-end gap-2">
                    <button type="submit"
                            class="flex-1 bg-brand-navy hover:bg-brand-blue text-white font-semibold py-2.5 px-4 rounded-xl text-sm transition">
                        Filter
                    </button>
                    <a href="{{ route('search.vacancies') }}"
                       class="px-3 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 text-sm" title="Reset Filter">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- 2-Column Browse + Detail -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- Left List -->
            <div class="lg:col-span-5 space-y-3">
                <div class="flex items-center justify-between text-sm text-slate-500 px-1">
                    <span>Menampilkan <strong class="text-slate-800">{{ $vacancies->total() }}</strong> lowongan aktif</span>
                </div>

                @forelse ($vacancies as $item)
                    @php
                        $isSelected = isset($vacancy) && $vacancy && $vacancy->id === $item->id;
                        $alreadyApplied = in_array($item->id, $appliedVacancyIds ?? []);
                    @endphp
                    <a href="{{ route('search.vacancyDetails', $item->id) }}"
                       class="block rounded-2xl bg-white p-4 border transition {{ $isSelected ? 'border-brand-blue ring-2 ring-brand-blue/20 shadow-md' : 'border-slate-200 hover:border-brand-blue/50 shadow-sm' }}">
                        <div class="flex items-start gap-3.5">
                            <img src="{{ $item->organizer?->avatar_url ?? asset('img/profile/avatar_default.png') }}"
                                 alt="Logo" class="w-11 h-11 rounded-xl object-cover border border-slate-100 shrink-0">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between gap-2">
                                    <h3 class="font-bold text-slate-900 truncate">{{ $item->title }}</h3>
                                    @if ($alreadyApplied)
                                        <span class="shrink-0 text-[11px] font-semibold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Sudah Melamar</span>
                                    @endif
                                </div>
                                <p class="text-sm text-slate-600">{{ $item->organizer?->organization_name ?? 'Organisasi' }}</p>
                                <div class="mt-2 flex flex-wrap gap-1.5 text-xs">
                                    <span class="px-2 py-0.5 rounded-md bg-brand-sky/60 text-brand-navy font-medium">{{ $item->category?->name ?? '-' }}</span>
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-medium">{{ $item->type?->name ?? '-' }}</span>
                                    @if ($item->salary)
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 font-semibold">Rp {{ number_format($item->salary, 0, ',', '.') }}</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-xs text-slate-500">{{ $item->location ?: ($item->organizer?->address ?? 'Indonesia') }}</p>
                            </div>
                        </div>
                    </a>
                @empty
                    <x-empty-state title="Lowongan tidak ditemukan" description="Coba ubah kata kunci, lokasi, kategori, atau tipe lowongan." />
                @endforelse

                <div class="pt-2">
                    {{ $vacancies->links() }}
                </div>
            </div>

            <!-- Right Detail Panel -->
            <div class="lg:col-span-7 lg:sticky lg:top-24">
                @if (isset($vacancy) && $vacancy)
                    @php $hasApplied = in_array($vacancy->id, $appliedVacancyIds ?? []); @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
                        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-6 border-b border-slate-100">
                            <div class="flex items-start gap-4">
                                <img src="{{ $vacancy->organizer?->avatar_url ?? asset('img/profile/avatar_default.png') }}"
                                     alt="Logo" class="w-14 h-14 rounded-2xl object-cover border border-slate-200">
                                <div>
                                    <h1 class="text-2xl font-bold text-slate-900">{{ $vacancy->title }}</h1>
                                    <p class="text-base font-medium text-brand-blue">{{ $vacancy->organizer?->organization_name ?? 'Organisasi' }}</p>
                                    <p class="text-sm text-slate-500 mt-1">{{ $vacancy->location ?: ($vacancy->organizer?->address ?? 'Indonesia') }}</p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                @auth('web')
                                    @if ($hasApplied)
                                        <a href="{{ route('career.index') }}"
                                           class="inline-flex items-center px-5 py-2.5 rounded-xl bg-emerald-100 text-emerald-800 font-semibold text-sm">
                                            Sudah Melamar &rarr;
                                        </a>
                                    @elseif (!$vacancy->status)
                                        <span class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-100 text-slate-500 font-semibold text-sm">
                                            Lowongan Ditutup
                                        </span>
                                    @else
                                        <button type="button" data-modal-target="apply-modal" data-modal-toggle="apply-modal"
                                                class="inline-flex items-center px-6 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white font-semibold text-sm shadow-sm transition">
                                            Lamar Sekarang
                                        </button>
                                    @endif
                                @elseauth('organizer')
                                    <span class="inline-flex items-center px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-medium">
                                        Akun Organizer
                                    </span>
                                @else
                                    <a href="{{ route('login') }}"
                                       class="inline-flex items-center px-6 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white font-semibold text-sm transition">
                                        Login untuk Melamar
                                    </a>
                                @endauth
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-5 border-b border-slate-100 text-sm">
                            <div>
                                <span class="text-xs text-slate-400 block">Kategori</span>
                                <span class="font-semibold text-slate-800">{{ $vacancy->category?->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-400 block">Tipe</span>
                                <span class="font-semibold text-slate-800">{{ $vacancy->type?->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-400 block">Gaji</span>
                                <span class="font-semibold text-slate-800">
                                    {{ $vacancy->salary ? 'Rp ' . number_format($vacancy->salary, 0, ',', '.') : 'Volunteer / Negosiasi' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-xs text-slate-400 block">Kuota</span>
                                <span class="font-semibold text-slate-800">{{ $vacancy->numberofworker }} orang</span>
                            </div>
                        </div>

                        <div class="pt-5">
                            <h2 class="text-base font-bold text-slate-900 mb-3">Deskripsi Pekerjaan</h2>
                            <div class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $vacancy->description }}</div>
                        </div>
                    </div>

                    @auth('web')
                        @if (!$hasApplied && $vacancy->status)
                            <!-- Apply Modal -->
                            <div id="apply-modal" tabindex="-1" aria-hidden="true"
                                 class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full bg-slate-900/50">
                                <div class="relative p-4 w-full max-w-lg max-h-full">
                                    <div class="relative bg-white rounded-2xl shadow-xl border border-slate-200">
                                        <div class="flex items-center justify-between p-5 border-b border-slate-100">
                                            <h3 class="text-lg font-bold text-slate-900">Lamar {{ $vacancy->title }}</h3>
                                            <button type="button" data-modal-hide="apply-modal"
                                                    class="text-slate-400 hover:text-slate-700 rounded-lg text-sm w-8 h-8 inline-flex justify-center items-center">&times;</button>
                                        </div>
                                        <form action="{{ route('vacancies.apply', $vacancy->id) }}" method="POST" enctype="multipart/form-data" class="p-5 space-y-4">
                                            @csrf
                                            <div>
                                                <label for="cover_letter" class="block text-sm font-medium text-slate-700 mb-1">Cover Letter (Opsional)</label>
                                                <textarea id="cover_letter" name="cover_letter" rows="4"
                                                          placeholder="Ceritakan singkat mengapa Anda cocok untuk posisi ini..."
                                                          class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue"></textarea>
                                            </div>
                                            <div>
                                                <label for="resume" class="block text-sm font-medium text-slate-700 mb-1">Upload CV / Resume (PDF, DOC, DOCX maks 2MB)</label>
                                                <input type="file" id="resume" name="resume" accept=".pdf,.doc,.docx"
                                                       class="block w-full text-sm text-slate-600 border border-slate-300 rounded-xl cursor-pointer bg-slate-50 p-2">
                                            </div>
                                            <div class="flex justify-end gap-2 pt-2">
                                                <button type="button" data-modal-hide="apply-modal"
                                                        class="px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-600 hover:bg-slate-50">Batal</button>
                                                <button type="submit"
                                                        class="px-5 py-2 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-sm font-semibold">Kirim Lamaran</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endauth
                @else
                    <x-empty-state title="Pilih lowongan untuk melihat detail" description="Klik salah satu kartu lowongan di sebelah kiri untuk melihat deskripsi lengkap dan melamar." />
                @endif
            </div>
        </div>
    </div>
</x-layout>
