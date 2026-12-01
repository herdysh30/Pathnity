<x-layout title="Detail Progres Lamaran — Pathnity">
    <div class="max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 space-y-6">
        <a href="{{ route('career.index') }}" class="inline-flex items-center text-sm font-semibold text-brand-blue hover:text-brand-orange">
            &larr; Kembali ke Karier Saya
        </a>

        <!-- Vacancy Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="flex items-start gap-4">
                    <img src="{{ $application->vacancy->organizer?->avatar_url ?? asset('img/profile/avatar_default.png') }}"
                         alt="Logo" class="w-14 h-14 rounded-2xl object-cover border border-slate-200">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">{{ $application->vacancy->title }}</h1>
                        <p class="text-base font-medium text-brand-blue">{{ $application->vacancy->organizer?->organization_name }}</p>
                        <p class="text-sm text-slate-500 mt-1">{{ $application->vacancy->location ?: $application->vacancy->organizer?->address }}</p>
                    </div>
                </div>
                <x-badge-status :status="$application->status" />
            </div>

            <div class="mt-5 grid grid-cols-2 sm:grid-cols-3 gap-4 pt-5 border-t border-slate-100 text-sm">
                <div>
                    <span class="text-xs text-slate-400 block">Kategori</span>
                    <span class="font-semibold">{{ $application->vacancy->category?->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Tipe</span>
                    <span class="font-semibold">{{ $application->vacancy->type?->name ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-xs text-slate-400 block">Gaji</span>
                    <span class="font-semibold">{{ $application->vacancy->salary ? 'Rp ' . number_format($application->vacancy->salary, 0, ',', '.') : 'Volunteer / Negosiasi' }}</span>
                </div>
            </div>

            <div class="mt-5 pt-5 border-t border-slate-100 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                {{ $application->vacancy->description }}
            </div>
        </div>

        <!-- Visual Recruitment Stepper -->
        @php
            $status = $application->status;
            $step1Done = true;
            $step2Reached = in_array($status, ['interview', 'accepted', 'interview-rejected', 'fired']);
            $step3Reached = in_array($status, ['accepted', 'fired']);
            $rejectedAtStep1 = $status === 'rejected';
            $rejectedAtStep2 = $status === 'interview-rejected';
        @endphp

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900 mb-6">Tahapan Seleksi</h2>

            <ol class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Step 1: Applied -->
                <li class="p-4 rounded-xl border {{ $rejectedAtStep1 ? 'border-red-300 bg-red-50' : 'border-brand-blue/30 bg-brand-sky/30' }}">
                    <div class="flex items-center gap-2 font-bold text-sm {{ $rejectedAtStep1 ? 'text-red-700' : 'text-brand-navy' }}">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs text-white {{ $rejectedAtStep1 ? 'bg-red-600' : 'bg-brand-navy' }}">1</span>
                        Lamaran Terkirim
                    </div>
                    <p class="mt-2 text-xs text-slate-600">
                        {{ $rejectedAtStep1 ? 'Lamaran Anda belum lolos tahap administrasi.' : 'Lamaran telah diterima oleh tim rekrutmen.' }}
                    </p>
                </li>

                <!-- Step 2: Interview -->
                <li class="p-4 rounded-xl border {{ $rejectedAtStep2 ? 'border-red-300 bg-red-50' : ($step2Reached ? 'border-brand-blue/30 bg-brand-sky/30' : 'border-slate-200 bg-slate-50') }}">
                    <div class="flex items-center gap-2 font-bold text-sm {{ $rejectedAtStep2 ? 'text-red-700' : ($step2Reached ? 'text-brand-navy' : 'text-slate-400') }}">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs text-white {{ $rejectedAtStep2 ? 'bg-red-600' : ($step2Reached ? 'bg-brand-blue' : 'bg-slate-300') }}">2</span>
                        Tahap Wawancara
                    </div>
                    <p class="mt-2 text-xs {{ $step2Reached ? 'text-slate-600' : 'text-slate-400' }}">
                        @if ($rejectedAtStep2)
                            Anda belum lolos pada tahap wawancara. Tetap semangat!
                        @elseif ($step2Reached)
                            Anda dijadwalkan / telah mengikuti tahap wawancara.
                        @else
                            Menunggu hasil peninjauan berkas.
                        @endif
                    </p>
                </li>

                <!-- Step 3: Final Decision -->
                <li class="p-4 rounded-xl border {{ $status === 'accepted' ? 'border-emerald-300 bg-emerald-50' : ($status === 'fired' ? 'border-slate-300 bg-slate-100' : 'border-slate-200 bg-slate-50') }}">
                    <div class="flex items-center gap-2 font-bold text-sm {{ $status === 'accepted' ? 'text-emerald-800' : ($status === 'fired' ? 'text-slate-700' : 'text-slate-400') }}">
                        <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs text-white {{ $status === 'accepted' ? 'bg-emerald-600' : ($status === 'fired' ? 'bg-slate-600' : 'bg-slate-300') }}">3</span>
                        Keputusan Akhir
                    </div>
                    <p class="mt-2 text-xs {{ $step3Reached ? 'text-slate-700' : 'text-slate-400' }}">
                        @if ($status === 'accepted')
                            Selamat! Anda resmi diterima pada posisi ini.
                        @elseif ($status === 'fired')
                            Masa kerja/volunteer Anda pada posisi ini telah berakhir.
                        @else
                            Menunggu keputusan akhir perusahaan/instansi.
                        @endif
                    </p>
                </li>
            </ol>

            <!-- Messages from Organizer -->
            @if ($application->interview_message || $application->accept_message)
                <div class="mt-6 space-y-3">
                    @if ($application->interview_message)
                        <div class="p-4 rounded-xl bg-brand-sky/40 border border-brand-blue/20">
                            <h3 class="text-sm font-bold text-brand-navy">Pesan Undangan Wawancara</h3>
                            <p class="mt-1 text-sm text-slate-700 whitespace-pre-line">{{ $application->interview_message }}</p>
                        </div>
                    @endif
                    @if ($application->accept_message)
                        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200">
                            <h3 class="text-sm font-bold text-emerald-800">Pesan Penerimaan</h3>
                            <p class="mt-1 text-sm text-emerald-900 whitespace-pre-line">{{ $application->accept_message }}</p>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-layout>
