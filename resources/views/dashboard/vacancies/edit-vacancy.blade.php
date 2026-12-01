<x-dashboard.layout title="Edit Lowongan — Pathnity Admin">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-bold text-slate-900">Edit Lowongan: {{ $vacancy->title }}</h1>
            <a href="{{ route('dashboard.vacancies') }}" class="text-sm text-brand-blue hover:underline">&larr; Kembali</a>
        </div>

        <form action="{{ route('admin.vacancies.update', $vacancy->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul *</label>
                <input type="text" name="title" value="{{ old('title', $vacancy->title) }}" required class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Organizer *</label>
                    <select name="organizer_id" required class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach ($organizers as $org)
                            <option value="{{ $org->id }}" {{ (string) old('organizer_id', $vacancy->organizer_id) === (string) $org->id ? 'selected' : '' }}>{{ $org->organization_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Status *</label>
                    <select name="status" required class="w-full rounded-xl border-slate-300 text-sm">
                        <option value="1" {{ old('status', $vacancy->status) ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ !old('status', $vacancy->status) ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                    <select name="category_id" required class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ (string) old('category_id', $vacancy->category_id) === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe *</label>
                    <select name="types_id" required class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach ($types as $type)
                            <option value="{{ $type->id }}" {{ (string) old('types_id', $vacancy->types_id) === (string) $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Gaji (Rp)</label>
                    <input type="number" name="salary" value="{{ old('salary', $vacancy->salary) }}" min="0" class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kuota *</label>
                    <input type="number" name="numberofworker" value="{{ old('numberofworker', $vacancy->numberofworker) }}" min="1" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
            </div>

            <div class="relative">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $vacancy->location) }}" data-location-autocomplete autocomplete="off" class="w-full rounded-xl border-slate-300 text-sm">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi *</label>
                <textarea name="description" rows="5" required class="w-full rounded-xl border-slate-300 text-sm">{{ old('description', $vacancy->description) }}</textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('dashboard.vacancies') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-brand-navy text-white text-sm font-semibold">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</x-dashboard.layout>
