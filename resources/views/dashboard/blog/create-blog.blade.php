<x-dashboard.layout title="Buat Artikel Blog — Pathnity Admin">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-bold text-slate-900">Buat Artikel Blog Baru</h1>
            <a href="{{ route('blogs.index') }}" class="text-sm text-brand-blue hover:underline">&larr; Kembali</a>
        </div>

        <form action="{{ route('create.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Judul *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required class="w-full rounded-xl border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Slug *</label>
                <input type="text" id="slug" name="slug" value="{{ old('slug') }}" required class="w-full rounded-xl border-slate-300 text-sm bg-slate-50">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Penulis *</label>
                    <input type="text" name="author" value="{{ old('author', auth('web')->user()->full_name) }}" required class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                    <select name="category_id" required class="w-full rounded-xl border-slate-300 text-sm">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Gambar Cover</label>
                <input type="file" name="image" accept="image/*" class="w-full text-xs border border-slate-300 rounded-xl p-2">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Konten</label>
                <input id="description" type="hidden" name="description" value="{{ old('description') }}">
                <trix-editor input="description" class="trix-content rounded-xl border-slate-300 min-h-[200px]"></trix-editor>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <a href="{{ route('blogs.index') }}" class="px-4 py-2 rounded-xl border text-sm text-slate-600">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-brand-orange text-white text-sm font-semibold">Publikasikan</button>
            </div>
        </form>
    </div>
</x-dashboard.layout>
