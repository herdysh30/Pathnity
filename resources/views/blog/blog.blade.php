<x-layout title="{{ $blog->title }} — Pathnity Blog">
    <div class="max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-8">
        <a href="{{ route('blogs.indexMainPage') }}" class="inline-flex items-center text-sm font-semibold text-brand-blue hover:text-brand-orange">
            &larr; Kembali ke Semua Artikel
        </a>

        <article class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            @if ($blog->image)
                <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title }}" class="w-full max-h-96 object-cover">
            @endif
            <div class="p-6 sm:p-10">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-brand-sky text-brand-navy mb-3">
                    {{ $blog->category?->name ?? 'Artikel' }}
                </span>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 leading-tight">{{ $blog->title }}</h1>
                <p class="mt-3 text-sm text-slate-500">
                    Ditulis oleh <strong class="text-slate-700">{{ $blog->author }}</strong> &bull; {{ $blog->created_at->format('d M Y') }}
                </p>

                <div class="mt-6 pt-6 border-t border-slate-100 prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $blog->description }}
                </div>
            </div>
        </article>

        @if (isset($relatedBlogs) && $relatedBlogs->isNotEmpty())
            <div>
                <h2 class="text-lg font-bold text-slate-900 mb-4">Artikel Terkait</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ($relatedBlogs as $related)
                        <a href="{{ route('blog.show', $related->id) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:border-brand-blue transition">
                            <h3 class="font-bold text-sm text-slate-900 line-clamp-2">{{ $related->title }}</h3>
                            <p class="text-xs text-slate-400 mt-2">{{ $related->created_at->diffForHumans() }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-layout>
