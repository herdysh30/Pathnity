<x-dashboard.layout title="Kelola Organizers — Pathnity Admin">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-slate-900">Daftar Organizers / Perusahaan</h1>
                <p class="text-xs text-slate-500">Kelola perusahaan, instansi, dan organisasi terdaftar.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form action="{{ route('dashboard.organizer.organizer') }}" method="GET" class="flex gap-2">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                           class="rounded-xl border-slate-300 text-sm w-48">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-brand-navy text-white text-xs font-semibold">Cari</button>
                </form>
                <a href="{{ route('organizer.pdf-report') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold flex items-center">
                    Export PDF
                </a>
                <a href="{{ route('organizer.create') }}" class="px-3.5 py-2 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-xs font-semibold flex items-center">
                    + Tambah Organizer
                </a>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-4 py-3">Organisasi</th>
                        <th class="px-4 py-3">Username</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Posisi</th>
                        <th class="px-4 py-3">Lowongan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($organizers as $org)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ $org->organization_name }}</td>
                            <td class="px-4 py-3">{{ $org->username }}</td>
                            <td class="px-4 py-3">{{ $org->email }}</td>
                            <td class="px-4 py-3">{{ $org->position }}</td>
                            <td class="px-4 py-3">{{ $org->vacancies_count ?? 0 }}</td>
                            <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('organizer.show', $org->id) }}" class="text-xs font-semibold text-brand-blue hover:underline">Detail</a>
                                <a href="{{ route('organizer.edit', $org->id) }}" class="text-xs font-semibold text-amber-600 hover:underline">Edit</a>
                                <form action="{{ route('organizer.destroy', $org->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus organizer ini beserta seluruh lowongannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-slate-500">Data organizer kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $organizers->links() }}</div>
    </div>
</x-dashboard.layout>
