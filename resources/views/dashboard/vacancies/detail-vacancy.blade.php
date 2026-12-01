<x-dashboard.layout title="Detail Lowongan — Pathnity Admin">
    <div class="max-w-4xl mx-auto space-y-6">
        <a href="{{ route('dashboard.vacancies') }}" class="text-sm font-semibold text-brand-blue hover:underline">&larr; Kembali ke Daftar Vacancies</a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">{{ $vacancy->title }}</h1>
                    <p class="text-sm font-medium text-brand-blue">{{ $vacancy->organizer?->organization_name }}</p>
                </div>
                <a href="{{ route('admin.vacancies.edit', $vacancy->id) }}" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-xs font-semibold">Edit</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 border-y border-slate-100 text-sm">
                <div><span class="text-xs text-slate-400 block">Kategori</span>{{ $vacancy->category?->name ?? '-' }}</div>
                <div><span class="text-xs text-slate-400 block">Tipe</span>{{ $vacancy->type?->name ?? '-' }}</div>
                <div><span class="text-xs text-slate-400 block">Gaji</span>{{ $vacancy->salary ? 'Rp ' . number_format($vacancy->salary, 0, ',', '.') : 'Volunteer' }}</div>
                <div><span class="text-xs text-slate-400 block">Kuota</span>{{ $vacancy->numberofworker }} orang</div>
            </div>

            <div class="text-sm text-slate-700 whitespace-pre-line">{{ $vacancy->description }}</div>
        </div>
    </div>
</x-dashboard.layout>
