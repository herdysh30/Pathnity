<x-dashboard.layout title="Kelola Blogs — Pathnity Admin">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Daftar Artikel Blog</h1>
                <p class="text-xs text-slate-500">Kelola artikel wawasan karier dan informasi platform.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form action="{{ route('blogs.index') }}" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / penulis..." class="rounded-xl border-slate-300 text-sm w-48">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-xs font-semibold">Cari</button>
                </form>
                <a href="{{ route('dashboard.blog.create') }}" class="px-4 py-2 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-xs font-semibold flex items-center">
                    + Buat Artikel
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Penulis</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($blogs as $blog)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $blog->title }}</td>
                            <td class="px-4 py-3">{{ $blog->author }}</td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded bg-brand-sky/70 text-brand-navy text-xs font-medium">{{ $blog->category?->name ?? '-' }}</span></td>
                            <td class="px-4 py-3 text-xs text-slate-400">{{ $blog->created_at->format('d M Y') }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('blogs.detail', $blog->id) }}" class="text-xs font-semibold text-brand-blue hover:underline">Detail</a>
                                <a href="{{ route('blogs.edit', $blog->id) }}" class="text-xs font-semibold text-amber-600 hover:underline">Edit</a>
                                <form action="{{ route('blogs.destroy', $blog->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada artikel blog.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $blogs->links() }}</div>
    </div>
</x-dashboard.layout>
