<x-dashboard.layout title="{{ $blog->title }} — Pathnity Admin">
    <div class="max-w-3xl mx-auto space-y-4">
        <a href="{{ route('blogs.index') }}" class="text-sm font-semibold text-brand-blue hover:underline">&larr; Kembali ke Daftar Blogs</a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            @if ($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full max-h-80 object-cover">
            @endif
            <div class="p-6 space-y-3">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-brand-sky text-brand-navy">{{ $blog->category?->name ?? '-' }}</span>
                        <h1 class="text-2xl font-bold text-slate-900 mt-2">{{ $blog->title }}</h1>
                        <p class="text-xs text-slate-500 mt-1">Oleh {{ $blog->author }} &bull; {{ $blog->created_at->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('blogs.edit', $blog->id) }}" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-xs font-semibold">Edit</a>
                </div>
                <div class="pt-4 border-t border-slate-100 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $blog->description }}
                </div>
            </div>
        </div>
    </div>
</x-dashboard.layout>
