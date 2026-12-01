<x-layout title="{{ $user->full_name }} — Profil Pathnity">
    <div class="max-w-5xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <!-- Profile Header Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="relative h-48 sm:h-60 bg-cover bg-center bg-brand-navy"
                 style="background-image: url('{{ $user->cover_url }}');">
                @if ($isOwner)
                    <button type="button" data-modal-target="header-modal" data-modal-toggle="header-modal"
                            class="absolute top-4 right-4 px-3.5 py-1.5 rounded-xl bg-white/90 hover:bg-white text-slate-800 text-xs font-semibold shadow">
                        Edit Profil &amp; Sampul
                    </button>
                @endif
            </div>

            <div class="px-6 pb-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 -mt-12 relative z-10">
                    <div class="flex flex-col sm:flex-row sm:items-end gap-4">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->full_name }}"
                             class="w-24 h-24 rounded-2xl object-cover border-4 border-white shadow-md bg-white">
                        <div class="pt-1">
                            <h1 class="text-2xl font-bold text-slate-900">{{ $user->full_name }}</h1>
                            <p class="text-sm font-medium text-brand-blue">{{ $user->headline ?: 'Talent / Pencari Karier' }}</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $user->address ?: 'Indonesia' }}</p>
                        </div>
                    </div>

                    @if ($isOwner)
                        <a href="{{ route('user.setting') }}"
                           class="inline-flex items-center px-4 py-2 rounded-xl border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            Pengaturan Akun
                        </a>
                    @endif
                </div>

                @if ($activeCareers->isNotEmpty())
                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-wrap gap-2 items-center">
                        <span class="text-xs font-semibold text-slate-500 mr-1">Karier Aktif:</span>
                        @foreach ($activeCareers as $career)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                {{ $career->vacancy->title }} @ {{ $career->vacancy->organizer?->organization_name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Experience Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Pengalaman Kerja &amp; Volunteer</h2>
                @if ($isOwner)
                    <button type="button" data-modal-target="add-experience-modal" data-modal-toggle="add-experience-modal"
                            class="px-3.5 py-1.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold">
                        + Tambah Pengalaman
                    </button>
                @endif
            </div>

            <div class="space-y-4">
                @forelse ($user->experiences as $exp)
                    <div class="p-4 rounded-xl border border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $exp->title }}</h3>
                            <p class="text-sm font-medium text-brand-blue">{{ $exp->company }} @if($exp->location) &bull; {{ $exp->location }} @endif</p>
                            <p class="text-xs text-slate-500 mt-1">
                                {{ $exp->start_date->format('M Y') }} &ndash; {{ $exp->is_current ? 'Sekarang' : ($exp->end_date ? $exp->end_date->format('M Y') : '-') }}
                            </p>
                            @if ($exp->description)
                                <p class="text-sm text-slate-600 mt-2">{{ $exp->description }}</p>
                            @endif
                        </div>
                        @if ($isOwner)
                            <form action="{{ route('profile.experiences.destroy', $exp->id) }}" method="POST" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada data pengalaman.</p>
                @endforelse
            </div>
        </div>

        <!-- Education Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Pendidikan</h2>
                @if ($isOwner)
                    <button type="button" data-modal-target="add-education-modal" data-modal-toggle="add-education-modal"
                            class="px-3.5 py-1.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold">
                        + Tambah Pendidikan
                    </button>
                @endif
            </div>

            <div class="space-y-4">
                @forelse ($user->educations as $edu)
                    <div class="p-4 rounded-xl border border-slate-100 bg-slate-50/70 flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                        <div>
                            <h3 class="font-bold text-slate-900">{{ $edu->institution }}</h3>
                            <p class="text-sm font-medium text-brand-blue">{{ $edu->degree }} @if($edu->field_of_study) &bull; {{ $edu->field_of_study }} @endif</p>
                            <p class="text-xs text-slate-500 mt-1">{{ $edu->start_year }} &ndash; {{ $edu->end_year ?: 'Sekarang' }}</p>
                            @if ($edu->description)
                                <p class="text-sm text-slate-600 mt-2">{{ $edu->description }}</p>
                            @endif
                        </div>
                        @if ($isOwner)
                            <form action="{{ route('profile.educations.destroy', $edu->id) }}" method="POST" class="shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada riwayat pendidikan.</p>
                @endforelse
            </div>
        </div>

        <!-- Skills Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Keahlian</h2>
                @if ($isOwner)
                    <button type="button" data-modal-target="add-skill-modal" data-modal-toggle="add-skill-modal"
                            class="px-3.5 py-1.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold">
                        + Tambah Keahlian
                    </button>
                @endif
            </div>

            <div class="flex flex-wrap gap-2">
                @forelse ($user->skills as $skill)
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-brand-sky/50 border border-brand-blue/20 text-sm text-brand-navy font-medium">
                        <span>{{ $skill->name }}</span>
                        @if ($skill->level)
                            <span class="text-[11px] text-slate-500">({{ $skill->level }})</span>
                        @endif
                        @if ($isOwner)
                            <form action="{{ route('profile.skills.destroy', $skill->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-bold ml-1">&times;</button>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada keahlian ditambahkan.</p>
                @endforelse
            </div>
        </div>
    </div>

    @if ($isOwner)
        <!-- Header Modal -->
        <div id="header-modal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 justify-center items-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center pb-3 border-b">
                    <h3 class="font-bold text-slate-900">Edit Header Profil</h3>
                    <button type="button" data-modal-hide="header-modal" class="text-slate-400 hover:text-slate-700">&times;</button>
                </div>
                <form action="{{ route('profile.header.update') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Status / Headline</label>
                        <input type="text" name="headline" value="{{ $user->headline }}" placeholder="cth. Fullstack Developer"
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Profil</label>
                        <input type="file" name="avatar" accept="image/*" class="w-full text-sm border border-slate-300 rounded-xl p-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Foto Sampul</label>
                        <input type="file" name="cover_image" accept="image/*" class="w-full text-sm border border-slate-300 rounded-xl p-1.5">
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-hide="header-modal" class="px-4 py-2 rounded-xl border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-sm font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Experience Modal -->
        <div id="add-experience-modal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 justify-center items-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center pb-3 border-b">
                    <h3 class="font-bold text-slate-900">Tambah Pengalaman</h3>
                    <button type="button" data-modal-hide="add-experience-modal" class="text-slate-400 hover:text-slate-700">&times;</button>
                </div>
                <form action="{{ route('profile.experiences.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="text" name="title" placeholder="Jabatan / Peran" required class="w-full rounded-xl border-slate-300 text-sm">
                    <input type="text" name="company" placeholder="Nama Perusahaan / Organisasi" required class="w-full rounded-xl border-slate-300 text-sm">
                    <input type="text" name="location" placeholder="Lokasi (opsional)" class="w-full rounded-xl border-slate-300 text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-slate-500">Tanggal Mulai</label>
                            <input type="date" name="start_date" required class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                        <div>
                            <label class="text-xs text-slate-500">Tanggal Selesai</label>
                            <input type="date" name="end_date" class="w-full rounded-xl border-slate-300 text-sm">
                        </div>
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="is_current" value="1" class="rounded border-slate-300"> Masih bekerja di sini
                    </label>
                    <textarea name="description" rows="3" placeholder="Deskripsi singkat (opsional)" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-hide="add-experience-modal" class="px-4 py-2 rounded-xl border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-sm font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Education Modal -->
        <div id="add-education-modal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 justify-center items-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center pb-3 border-b">
                    <h3 class="font-bold text-slate-900">Tambah Pendidikan</h3>
                    <button type="button" data-modal-hide="add-education-modal" class="text-slate-400 hover:text-slate-700">&times;</button>
                </div>
                <form action="{{ route('profile.educations.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="text" name="institution" placeholder="Nama Sekolah / Universitas" required class="w-full rounded-xl border-slate-300 text-sm">
                    <input type="text" name="degree" placeholder="Gelar (cth. S1, SMA)" required class="w-full rounded-xl border-slate-300 text-sm">
                    <input type="text" name="field_of_study" placeholder="Jurusan / Bidang Studi" class="w-full rounded-xl border-slate-300 text-sm">
                    <div class="grid grid-cols-2 gap-3">
                        <input type="number" name="start_year" placeholder="Tahun Masuk" min="1950" max="2100" required class="w-full rounded-xl border-slate-300 text-sm">
                        <input type="number" name="end_year" placeholder="Tahun Lulus" min="1950" max="2100" class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <textarea name="description" rows="2" placeholder="Catatan (opsional)" class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-hide="add-education-modal" class="px-4 py-2 rounded-xl border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-sm font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Add Skill Modal -->
        <div id="add-skill-modal" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 justify-center items-center bg-slate-900/50 p-4">
            <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center pb-3 border-b">
                    <h3 class="font-bold text-slate-900">Tambah Keahlian</h3>
                    <button type="button" data-modal-hide="add-skill-modal" class="text-slate-400 hover:text-slate-700">&times;</button>
                </div>
                <form action="{{ route('profile.skills.store') }}" method="POST" class="mt-4 space-y-3">
                    @csrf
                    <input type="text" name="name" placeholder="Nama keahlian (cth. Laravel, Public Speaking)" required class="w-full rounded-xl border-slate-300 text-sm">
                    <select name="level" class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate" selected>Intermediate</option>
                        <option value="Advanced">Advanced</option>
                        <option value="Expert">Expert</option>
                    </select>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" data-modal-hide="add-skill-modal" class="px-4 py-2 rounded-xl border text-sm">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-sm font-semibold">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</x-layout>
