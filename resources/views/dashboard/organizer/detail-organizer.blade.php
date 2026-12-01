<x-dashboard.layout title="Detail Organizer — Pathnity Admin">
    <div class="max-w-4xl mx-auto space-y-6">
        <a href="{{ route('dashboard.organizer.organizer') }}" class="text-sm font-semibold text-brand-blue hover:underline">&larr; Kembali ke Daftar Organizers</a>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <img src="{{ $organizer->avatar_url }}" alt="{{ $organizer->organization_name }}" class="w-16 h-16 rounded-2xl object-cover border">
                    <div>
                        <h1 class="text-xl font-bold text-slate-900">{{ $organizer->organization_name }}</h1>
                        <p class="text-sm text-brand-blue">{{ '@' . $organizer->username }} &bull; {{ $organizer->position }}</p>
                    </div>
                </div>
                <a href="{{ route('organizer.edit', $organizer->id) }}" class="px-4 py-2 rounded-xl bg-brand-orange text-white text-xs font-semibold">Edit Organizer</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4 border-t border-slate-100 text-sm">
                <div><span class="text-xs text-slate-400 block">Email</span>{{ $organizer->email }}</div>
                <div><span class="text-xs text-slate-400 block">Telepon</span>{{ $organizer->phone_number }}</div>
                <div><span class="text-xs text-slate-400 block">Website</span>{{ $organizer->website ?: '-' }}</div>
                <div><span class="text-xs text-slate-400 block">NPWP / Tax ID</span>{{ $organizer->tax_id ?: '-' }}</div>
                <div class="sm:col-span-2"><span class="text-xs text-slate-400 block">Alamat</span>{{ $organizer->address }}</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-slate-900 mb-3">Lowongan Dimiliki ({{ $organizer->vacancies->count() }})</h2>
            <div class="divide-y divide-slate-100 text-sm">
                @forelse ($organizer->vacancies as $vac)
                    <div class="py-2.5 flex items-center justify-between">
                        <span class="font-medium text-slate-800">{{ $vac->title }}</span>
                        <a href="{{ route('dashboard.detail-vacancy', $vac->id) }}" class="text-xs font-semibold text-brand-blue hover:underline">Detail</a>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm">Belum ada lowongan.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-dashboard.layout>
