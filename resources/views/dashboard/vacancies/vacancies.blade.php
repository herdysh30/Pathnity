<x-dashboard.layout title="Kelola Lowongan — Pathnity Admin">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Daftar Lowongan (Vacancies)</h1>
                <p class="text-xs text-slate-500">Pantau, ubah, atau moderasi seluruh lowongan dari organizer.</p>
            </div>
            <form action="{{ route('dashboard.vacancies') }}" method="GET" class="flex flex-wrap gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul / organizer..." class="rounded-xl border-slate-300 text-sm w-44">
                <select name="category" class="rounded-xl border-slate-300 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border-slate-300 text-sm">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-xs font-semibold">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Organizer</th>
                        <th class="px-4 py-3">Kategori / Tipe</th>
                        <th class="px-4 py-3">Pelamar</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($vacancies as $vacancy)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $vacancy->title }}</td>
                            <td class="px-4 py-3">{{ $vacancy->organizer?->organization_name ?? '-' }}</td>
                            <td class="px-4 py-3 text-xs">{{ $vacancy->category?->name }} &bull; {{ $vacancy->type?->name }}</td>
                            <td class="px-4 py-3">{{ $vacancy->applications_count ?? 0 }}</td>
                            <td class="px-4 py-3">
                                <form action="{{ route('admin.vacancies.toggleStatus', $vacancy->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $vacancy->status ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $vacancy->status ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('dashboard.detail-vacancy', $vacancy->id) }}" class="text-xs font-semibold text-brand-blue hover:underline">Detail</a>
                                <a href="{{ route('admin.vacancies.edit', $vacancy->id) }}" class="text-xs font-semibold text-amber-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.vacancies.destroy', $vacancy->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus lowongan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Data lowongan kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $vacancies->links() }}</div>
    </div>
</x-dashboard.layout>
