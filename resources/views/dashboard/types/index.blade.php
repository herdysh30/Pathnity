<x-dashboard.layout title="Kelola Tipe Pekerjaan — Pathnity Admin">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Tambah Tipe Pekerjaan</h2>
            <form action="{{ route('admin.types.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Tipe *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="cth. FullTime, Remote, Volunteer"
                           class="w-full rounded-xl border-slate-300 text-sm">
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-brand-orange hover:bg-brand-orange-dark text-white text-sm font-semibold">
                    Tambah Tipe
                </button>
            </form>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h1 class="text-xl font-bold text-slate-900">Daftar Tipe Pekerjaan</h1>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Slug</th>
                            <th class="px-4 py-3">Lowongan</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($types as $type)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $type->name }}</td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $type->slug }}</td>
                                <td class="px-4 py-3">{{ $type->vacancies_count }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <button type="button" data-modal-target="edit-type-{{ $type->id }}" data-modal-toggle="edit-type-{{ $type->id }}"
                                            class="text-xs font-semibold text-amber-600 hover:underline">Edit</button>
                                    <form action="{{ route('admin.types.destroy', $type->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus tipe ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>

                            <div id="edit-type-{{ $type->id }}" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 justify-center items-center bg-slate-900/50 p-4">
                                <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-sm">
                                    <h3 class="font-bold text-slate-900 mb-3">Edit Tipe Pekerjaan</h3>
                                    <form action="{{ route('admin.types.update', $type->id) }}" method="POST" class="space-y-4">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $type->name }}" required class="w-full rounded-xl border-slate-300 text-sm">
                                        <div class="flex justify-end gap-2">
                                            <button type="button" data-modal-hide="edit-type-{{ $type->id }}" class="px-4 py-2 rounded-xl border text-sm">Batal</button>
                                            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-navy text-white text-sm font-semibold">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-slate-500">Belum ada tipe pekerjaan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $types->links() }}</div>
        </div>
    </div>
</x-dashboard.layout>
