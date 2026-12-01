<x-layout title="Notifikasi — Pathnity">
    <div class="max-w-4xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Notifikasi</h1>
                <p class="text-sm text-slate-500">Pembaruan tahapan lamaran, jadwal wawancara, dan status karier.</p>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('notifications.index', ['filter' => 'all']) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ ($filter ?? 'all') === 'all' ? 'bg-brand-navy text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                    Semua
                </a>
                <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-semibold {{ ($filter ?? 'all') === 'unread' ? 'bg-brand-navy text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                    Belum Dibaca ({{ $unreadCount }})
                </a>
                @if ($unreadCount > 0)
                    <form action="{{ route('notifications.readAll') }}" method="POST">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-semibold bg-brand-orange hover:bg-brand-orange-dark text-white transition">
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 divide-y divide-slate-100 overflow-hidden">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data;
                    $isUnread = is_null($notification->read_at);
                @endphp
                <div class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 {{ $isUnread ? 'bg-brand-sky/25' : 'bg-white' }}">
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-2">
                            @if ($isUnread)
                                <span class="w-2.5 h-2.5 rounded-full bg-brand-orange shrink-0"></span>
                            @endif
                            <h3 class="text-sm font-bold text-slate-900">{{ $data['title'] ?? 'Notifikasi' }}</h3>
                            @if (!empty($data['stage']))
                                <x-badge-status :status="$data['stage']" />
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-slate-700">{{ $data['message'] ?? '' }}</p>
                        <p class="mt-1.5 text-xs text-slate-400">
                            {{ $notification->created_at->diffForHumans() }} &bull; {{ $data['vacancy_title'] ?? '' }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        @if (!empty($data['url']))
                            <form action="{{ route('notifications.read', ['id' => $notification->id, 'redirect' => 1]) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg bg-brand-navy hover:bg-brand-blue text-white text-xs font-semibold transition">
                                    Lihat Detail
                                </button>
                            </form>
                        @endif
                        @if ($isUnread)
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 text-xs font-medium">
                                    Tandai Dibaca
                                </button>
                            </form>
                        @endif
                        <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-2.5 py-1.5 rounded-lg text-red-600 hover:bg-red-50 text-xs font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-8">
                    <x-empty-state title="Belum ada notifikasi" description="Setiap pembaruan lamaran atau jadwal wawancara akan muncul di sini." />
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $notifications->links() }}
        </div>
    </div>
</x-layout>
