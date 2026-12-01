<x-layout title="Pelamar {{ $vacancy->title }} — Pathnity">
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('dashorg.index') }}" class="text-sm font-semibold text-brand-blue hover:text-brand-orange">&larr; Kembali ke Dashboard</a>
                <h1 class="text-2xl font-bold text-slate-900 mt-1">Pelamar: {{ $vacancy->title }}</h1>
                <p class="text-sm text-slate-500">{{ $vacancy->category?->name }} &bull; {{ $vacancy->type?->name }}</p>
            </div>

            <!-- Filter Status -->
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('dashorg.seeApplicants', $vacancy->id) }}"
                   class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ !request('status') ? 'bg-brand-navy text-white' : 'bg-white border border-slate-200 text-slate-700' }}">Semua</a>
                @foreach (['pending', 'interview', 'accepted', 'rejected', 'interview-rejected'] as $st)
                    <a href="{{ route('dashorg.seeApplicants', ['vacancy' => $vacancy->id, 'status' => $st]) }}"
                       class="px-3 py-1.5 rounded-xl text-xs font-semibold {{ request('status') === $st ? 'bg-brand-navy text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                        {{ ucfirst($st) }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="text-xs text-slate-500 uppercase bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3">Pelamar</th>
                            <th class="px-6 py-3">Lokasi &amp; Kontak</th>
                            <th class="px-6 py-3">CV &amp; Profil</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Tahapan Seleksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($applicants as $applicant)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $applicant->user?->full_name ?? 'N/A' }}</p>
                                    @if ($applicant->cover_letter)
                                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-2 max-w-xs">{{ $applicant->cover_letter }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs">
                                    <p>{{ $applicant->user?->address ?? '-' }}</p>
                                    <p class="text-slate-500">{{ $applicant->user?->phone_number ?? '-' }}</p>
                                </td>
                                <td class="px-6 py-4 space-x-3 text-xs font-semibold">
                                    @if ($applicant->resume)
                                        <a href="{{ asset('storage/' . $applicant->resume) }}" target="_blank" class="text-brand-orange hover:underline">Lihat CV</a>
                                    @endif
                                    @if ($applicant->user)
                                        <a href="{{ route('applicants.profile', $applicant->user->id) }}" class="text-brand-blue hover:underline">Profil</a>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <x-badge-status :status="$applicant->status" />
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end flex-wrap gap-2">
                                        @if ($applicant->status === 'pending')
                                            <button type="button" data-modal-target="interviewModal-{{ $applicant->id }}" data-modal-toggle="interviewModal-{{ $applicant->id }}"
                                                    class="px-3 py-1.5 rounded-lg bg-brand-blue hover:bg-brand-navy text-white text-xs font-semibold">
                                                Undang Interview
                                            </button>
                                            <form action="{{ route('applicant.updateStatus', ['application' => $applicant->id, 'status' => 'rejected']) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold">
                                                    Tolak
                                                </button>
                                            </form>
                                        @elseif ($applicant->status === 'interview')
                                            <button type="button" data-modal-target="acceptModal-{{ $applicant->id }}" data-modal-toggle="acceptModal-{{ $applicant->id }}"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold">
                                                Terima
                                            </button>
                                            <form action="{{ route('applicant.updateStatus', ['application' => $applicant->id, 'status' => 'interview-rejected']) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-700 text-xs font-semibold">
                                                    Tolak Interview
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">Selesai</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Interview Modal -->
                            <div id="interviewModal-{{ $applicant->id }}" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 justify-center items-center bg-slate-900/50 p-4">
                                <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md">
                                    <h2 class="text-lg font-bold text-slate-900 mb-3">Jadwal Wawancara — {{ $applicant->user?->full_name }}</h2>
                                    <form action="{{ route('applicants.interview', $applicant->id) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <textarea name="interview_message" rows="4" required
                                                  placeholder="Masukkan tanggal, jam, lokasi atau tautan meeting wawancara..."
                                                  class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" data-modal-hide="interviewModal-{{ $applicant->id }}" class="px-4 py-2 rounded-xl border text-sm">Batal</button>
                                            <button type="submit" class="px-4 py-2 rounded-xl bg-brand-blue text-white text-sm font-semibold">Kirim Undangan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Accept Modal -->
                            <div id="acceptModal-{{ $applicant->id }}" tabindex="-1" aria-hidden="true" class="hidden fixed inset-0 z-50 justify-center items-center bg-slate-900/50 p-4">
                                <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md">
                                    <h2 class="text-lg font-bold text-slate-900 mb-3">Terima Pelamar — {{ $applicant->user?->full_name }}</h2>
                                    <form action="{{ route('applicants.accept', $applicant->id) }}" method="POST" class="space-y-4">
                                        @csrf
                                        <textarea name="accept_message" rows="4" required
                                                  placeholder="Masukkan instruksi onboarding atau tanggal mulai kerja..."
                                                  class="w-full rounded-xl border-slate-300 text-sm"></textarea>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" data-modal-hide="acceptModal-{{ $applicant->id }}" class="px-4 py-2 rounded-xl border text-sm">Batal</button>
                                            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-sm font-semibold">Konfirmasi Terima</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-500">Belum ada pelamar pada lowongan ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>{{ $applicants->links() }}</div>
    </div>
</x-layout>
