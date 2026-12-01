<x-layout title="Edit Lowongan — Pathnity">
    <div class="max-w-2xl mx-auto w-full px-4 py-8">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-slate-900">Edit Lowongan</h1>
                <a href="{{ route('dashorg.index') }}" class="text-sm text-brand-blue hover:underline">&larr; Dashboard</a>
            </div>

            <form action="{{ route('vacancies.update', $vacancy->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Lowongan *</label>
                    <input type="text" name="title" value="{{ old('title', $vacancy->title) }}" required
                           class="w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                        <select name="category_id" required class="w-full rounded-xl border-slate-300 text-sm">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $vacancy->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe *</label>
                        <select name="types_id" required class="w-full rounded-xl border-slate-300 text-sm">
                            @foreach ($types as $type)
                                <option value="{{ $type->id }}" {{ (string) old('types_id', $vacancy->types_id) === (string) $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Gaji (Rp)</label>
                        <input type="number" name="salary" value="{{ old('salary', $vacancy->salary) }}" min="0"
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota Pekerja *</label>
                        <input type="number" name="numberofworker" value="{{ old('numberofworker', $vacancy->numberofworker) }}" min="1" required
                               class="w-full rounded-xl border-slate-300 text-sm">
                    </div>
                </div>

                <div class="relative">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $vacancy->location) }}"
                           data-location-autocomplete autocomplete="off"
                           class="w-full rounded-xl border-slate-300 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi &amp; Kualifikasi *</label>
                    <textarea name="description" rows="6" required class="w-full rounded-xl border-slate-300 text-sm">{{ old('description', $vacancy->description) }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('dashorg.index') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-sm font-semibold">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
