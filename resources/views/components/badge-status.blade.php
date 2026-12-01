@props(['status'])

@php
    $styles = match ($status) {
        'accepted' => ['bg-emerald-100 text-emerald-800 border-emerald-200', 'Diterima'],
        'interview' => ['bg-brand-sky text-brand-navy border-brand-blue/20', 'Wawancara'],
        'pending' => ['bg-amber-100 text-amber-800 border-amber-200', 'Menunggu Review'],
        'rejected' => ['bg-red-100 text-red-700 border-red-200', 'Ditolak'],
        'interview-rejected' => ['bg-rose-100 text-rose-700 border-rose-200', 'Tidak Lolos Wawancara'],
        'fired' => ['bg-slate-200 text-slate-700 border-slate-300', 'Berakhir'],
        default => ['bg-slate-100 text-slate-700 border-slate-200', ucfirst((string) $status)],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {$styles[0]}"]) }}>
    {{ $styles[1] }}
</span>
