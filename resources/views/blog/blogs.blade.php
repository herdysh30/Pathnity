<x-layout title="Artikel & Tips Karier — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Blog &amp; Wawasan Karier</h1>
                <p class="text-sm text-slate-500 mt-1">Panduan seputar dunia kerja, wawancara, dan kontribusi sosial.</p>
            </div>

            <form action="{{ route('blogs.indexMainPage') }}" method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..."
                       class="rounded-xl border-slate-300 text-sm w-52 focus:ring-brand-blue focus:border-brand-blue">
                <select name="category" class="rounded-xl border-slate-300 text-sm focus:ring-brand-blue focus:border-brand-blue">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy hover:bg-brand-blue text-white text-sm font-semibold">Cari</button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($blogs as $blog)
                <a href="{{ route('blog.show', $blog->id) }}"
                   class="group bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md overflow-hidden transition flex flex-col">
                    <div class="aspect-video bg-slate-100 overflow-hidden">
                        <img src="{{ $blog->image ? asset('storage/' . $blog->image) : asset('img/blog/career.png') }}"
                             alt="{{ $blog->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <span class="inline-block self-start px-2.5 py-0.5 rounded-full text-xs font-semibold bg-brand-sky text-brand-navy mb-2">
                            {{ $blog->category?->name ?? 'Artikel' }}
                        </span>
                        <h2 class="text-lg font-bold text-slate-900 group-hover:text-brand-blue line-clamp-2">{{ $blog->title }}</h2>
                        <p class="mt-2 text-sm text-slate-600 line-clamp-3">{{ Str::limit(strip_tags($blog->description), 120) }}</p>
                        <p class="mt-auto pt-4 text-xs text-slate-400">{{ $blog->author }} &bull; {{ $blog->created_at->diffForHumans() }}</p>
                    </div>
                </a>
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state title="Belum ada artikel" description="Coba gunakan kata kunci pencarian yang lain." />
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $blogs->links() }}
        </div>
    </div>
</x-layout>
