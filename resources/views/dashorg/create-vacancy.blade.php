<x-layout title="Buat Lowongan Baru — Pathnity">
    <div class="max-w-2xl mx-auto w-full px-4 py-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Buat Lowongan Baru</h1>
                    <p class="text-sm text-slate-500 mt-1">Publikasikan lowongan pekerjaan atau program volunteer.</p>
                </div>
                <a href="{{ route('dashorg.index') }}" class="text-sm text-brand-blue hover:underline">&larr; Dashboard</a>
            </div>

            <form action="{{ route('vacancies.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Lowongan *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="cth. Fullstack Web Developer"
                           class="w-full rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                        <select name="category_id" required class="w-full rounded-xl border-slate-300 text-sm">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe *</label>
                        <select name="types_id" required class="w-full rounded-xl border-slate-300 text-sm">
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}" {{ (string) old('types_id') === (string) $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Gaji (Rp, kosongkan jika Volunteer)</label>
                        <input type="number" name="salary" value="{{ old('salary') }}" min="0" placeholder="cth. 8000000"
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota Pekerja *</label>
                        <input type="number" name="numberofworker" value="{{ old('numberofworker', 1) }}" min="1" required
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>

                <div class="relative">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Penempatan</label>
                    <input type="text" name="location" value="{{ old('location', auth('organizer')->user()->address) }}"
                           data-location-autocomplete autocomplete="off" placeholder="Kota atau Provinsi"
                           class="w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi &amp; Kualifikasi *</label>
                    <input id="description" type="hidden" name="description" value="{{ old('description') }}">
                    <trix-editor input="description" class="trix-content rounded-xl border-slate-300 min-h-[180px] bg-white"></trix-editor>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('dashorg.index') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-sm font-semibold">
                        Publikasikan Lowongan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
