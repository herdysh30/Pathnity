<x-layout title="Semua Lowongan Aktif — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('dashorg.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-orange">&larr; Dashboard Organizer</a>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">Lowongan Aktif</h1>
            </div>
            <a href="{{ route('vacancies.create') }}" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-sm font-semibold">+ Buat Lowongan</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($vacancies as $vacancy)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-slate-900">{{ $vacancy->title }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $vacancy->category?->name }} &bull; {{ $vacancy->type?->name }}</p>
                        <p class="text-sm text-brand-blue font-semibold mt-2">{{ $vacancy->applications_count }} Pelamar</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center">
                        <a href="{{ route('dashorg.seeApplicants', $vacancy->id) }}" class="text-xs font-semibold text-brand-orange hover:underline">Lihat Pelamar</a>
                        <a href="{{ route('vacancies.edit', $vacancy->id) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                    </div>
                </div>
            @empty
                <div class="md:col-span-3">
                    <x-empty-state title="Belum ada lowongan aktif" />
                </div>
            @endforelse
        </div>

        <div>{{ $vacancies->links() }}</div>
    </div>
</x-layout>
