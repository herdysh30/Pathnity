<x-layout title="Pathnity — Temukan Pekerjaan & Kegiatan Volunteer">
    <!-- Hero Section -->
    <section class="relative bg-brand-navy overflow-hidden pt-28 pb-20 lg:pt-36 lg:pb-28">
        <div class="absolute inset-0 bg-cover bg-center opacity-20"
             style="background-image: url('{{ asset('img/background/background.jpg') }}');"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-brand-navy via-brand-navy/95 to-brand-blue/90"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-orange/20 text-brand-orange border border-brand-orange/30 mb-4">
                    Portal Karier & Relawan Indonesia
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Temukan Karier Impian &amp; Kesempatan <span class="text-brand-orange">Volunteer</span> Terbaik
                </h1>
                <p class="mt-4 text-base sm:text-lg text-brand-sky/90 max-w-2xl">
                    Terhubung langsung dengan perusahaan dan organisasi terverifikasi di seluruh Indonesia. Lamar pekerjaan, pantau progres seleksi, dan bangun portofolio karier Anda.
                </p>

                <!-- Search Form with Location Autocomplete -->
                <form action="{{ route('search.vacancies') }}" method="GET"
                      class="mt-8 bg-white p-3 rounded-2xl shadow-2xl grid grid-cols-1 md:grid-cols-12 gap-3">
                    <div class="md:col-span-5">
                        <label for="home-search" class="sr-only">Kata kunci</label>
                        <input id="home-search" type="text" name="search" value="{{ request('search') }}"
                               placeholder="Jabatan, kata kunci, atau perusahaan..."
                               class="w-full rounded-xl border-slate-200 text-sm text-slate-800 px-4 py-3 focus:ring-brand-blue focus:border-brand-blue" />
                    </div>
                    <div class="md:col-span-5 relative">
                        <label for="home-location" class="sr-only">Lokasi</label>
                        <input id="home-location" type="text" name="location" value="{{ request('location') }}"
                               data-location-autocomplete autocomplete="off"
                               placeholder="Kota atau provinsi (cth. Bandung, Jakarta)"
                               class="w-full rounded-xl border-slate-200 text-sm text-slate-800 px-4 py-3 focus:ring-brand-blue focus:border-brand-blue" />
                    </div>
                    <div class="md:col-span-2">
                        <button type="submit"
                                class="w-full h-full bg-brand-orange hover:bg-brand-orange-dark text-white font-semibold rounded-xl px-5 py-3 text-sm transition shadow-sm">
                            Cari
                        </button>
                    </div>
                </form>

                <p class="mt-4 text-sm text-brand-sky/80">
                    Atau jelajahi langsung
                    <a href="#rekomendasi" class="text-brand-orange font-semibold hover:underline">Rekomendasi Lowongan &amp; Volunteer</a>
                </p>
            </div>
        </div>
    </section>

    <!-- Jobs & Volunteer Recommendations -->
    <section id="rekomendasi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Jobs for You -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-brand-navy">Jobs for You!</h2>
                        <p class="text-sm text-slate-500">Lowongan kerja aktif terbaru untuk Anda</p>
                    </div>
                    <a href="{{ route('search.vacancies') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-orange transition">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse ($jobs as $job)
                        <a href="{{ route('search.vacancyDetails', $job->id) }}"
                           class="block rounded-xl border border-slate-200 p-4 hover:border-brand-blue hover:shadow-md transition group">
                            <div class="flex items-start gap-4">
                                <img src="{{ $job->organizer?->avatar_url ?? asset('img/programmer.png') }}"
                                     alt="{{ $job->organizer?->organization_name ?? 'Organizer' }}"
                                     class="w-12 h-12 rounded-xl object-cover border border-slate-100 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-semibold text-slate-900 group-hover:text-brand-blue truncate">{{ $job->title }}</h3>
                                        <span class="shrink-0 text-xs font-medium px-2.5 py-0.5 rounded-full bg-brand-sky/70 text-brand-navy">
                                            {{ $job->type?->name ?? 'Job' }}
                                        </span>
                                    </div>
                                    <p class="text-sm text-slate-600 mt-0.5">{{ $job->organizer?->organization_name ?? 'Organisasi' }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                        <span>{{ $job->location ?: ($job->organizer?->address ?? 'Indonesia') }}</span>
                                        <span>&bull; {{ $job->category?->name ?? '-' }}</span>
                                        @if ($job->salary)
                                            <span class="font-semibold text-emerald-700">Rp {{ number_format($job->salary, 0, ',', '.') }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <x-empty-state title="Belum ada lowongan kerja aktif" description="Nantikan pembaruan lowongan terbaru dari mitra kami." />
                    @endforelse
                </div>
            </div>

            <!-- Volunteer Opportunities -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-xl font-bold text-brand-navy">Volunteer Spotlight</h2>
                        <p class="text-sm text-slate-500">Kontribusi sosial &amp; kegiatan kerelawanan aktif</p>
                    </div>
                    <a href="{{ route('search.vacancies', ['type' => $volunteers->first()?->types_id]) }}"
                       class="text-sm font-semibold text-brand-blue hover:text-brand-orange transition">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="space-y-4">
                    @forelse ($volunteers as $volunteer)
                        <a href="{{ route('search.vacancyDetails', $volunteer->id) }}"
                           class="block rounded-xl border border-slate-200 p-4 hover:border-brand-orange hover:shadow-md transition group">
                            <div class="flex items-start gap-4">
                                <img src="{{ $volunteer->organizer?->avatar_url ?? asset('img/community.png') }}"
                                     alt="{{ $volunteer->organizer?->organization_name ?? 'Organizer' }}"
                                     class="w-12 h-12 rounded-xl object-cover border border-slate-100 shrink-0">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="font-semibold text-slate-900 group-hover:text-brand-orange truncate">{{ $volunteer->title }}</h3>
                                        <span class="shrink-0 text-xs font-medium px-2.5 py-0.5 rounded-full bg-orange-100 text-brand-orange-dark">
                                            Volunteer
                                        </span>
                                    </div>
                                    <p class="text-sm text-slate-600 mt-0.5">{{ $volunteer->organizer?->organization_name ?? 'Komunitas' }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">
                                        <span>{{ $volunteer->location ?: ($volunteer->organizer?->address ?? 'Indonesia') }}</span>
                                        <span>&bull; {{ $volunteer->category?->name ?? '-' }}</span>
                                        <span>&bull; Kuota {{ $volunteer->numberofworker }} orang</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <x-empty-state title="Belum ada program volunteer aktif" description="Nantikan kesempatan relawan berikutnya." />
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- Partner Organizers Strip -->
    @if ($organizers->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center">
                <h2 class="text-lg font-bold text-slate-900">Perusahaan &amp; Organisasi Terdaftar</h2>
                <p class="text-sm text-slate-500 mt-1">Berbagai instansi aktif membuka peluang karier dan volunteer</p>
                <div class="mt-6 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    @foreach ($organizers as $org)
                        <a href="{{ route('search.vacancies', ['search' => $org->organization_name]) }}"
                           class="p-3 rounded-xl border border-slate-100 bg-slate-50 hover:bg-brand-sky/30 hover:border-brand-blue/30 transition flex flex-col items-center justify-center gap-2">
                            <img src="{{ $org->avatar_url }}" alt="{{ $org->organization_name }}" class="w-10 h-10 rounded-full object-cover">
                            <span class="text-xs font-semibold text-slate-700 line-clamp-1">{{ $org->organization_name }}</span>
                            <span class="text-[11px] text-slate-500">{{ $org->vacancies_count }} lowongan</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Latest Blog Section -->
    <section class="bg-brand-navy py-14 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold">Artikel &amp; Panduan Karier</h2>
                    <p class="text-sm text-brand-sky/80 mt-1">Tips wawancara, penyusunan CV, dan wawasan dunia kerja</p>
                </div>
                <a href="{{ route('blogs.indexMainPage') }}" class="text-sm font-semibold text-brand-orange hover:underline">
                    Semua Artikel &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($blogs as $blog)
                    <a href="{{ route('blog.show', $blog->id) }}"
                       class="group bg-white/10 hover:bg-white/15 rounded-2xl overflow-hidden border border-white/10 transition flex flex-col">
                        <div class="aspect-video bg-brand-blue/40 overflow-hidden">
                            <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('img/blog/career.png') }}"
                                 alt="{{ $blog->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        </div>
                        <div class="p-4 flex-1 flex flex-col">
                            <span class="inline-block self-start text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-brand-orange/20 text-brand-orange mb-2">
                                {{ $blog->category?->name ?? 'Artikel' }}
                            </span>
                            <h3 class="font-semibold text-white group-hover:text-brand-orange transition line-clamp-2">
                                {{ $blog->title }}
                            </h3>
                            <p class="mt-auto pt-3 text-xs text-brand-sky/70">
                                {{ $blog->author }} &bull; {{ $blog->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
