@if($unreadActivityNotifications->isNotEmpty())
    <div class="glass-card border-blue-200/70 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="p-2 bg-blue-50 border border-blue-100 text-blue-600 rounded-xl shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                </span>
                <div class="min-w-0">
                    <h3 class="text-sm font-bold text-slate-800">Notifikasi Kegiatan</h3>
                    <p class="text-[11px] text-slate-500 font-medium">Ada kegiatan baru dari pengelola asrama.</p>
                </div>
            </div>
            <a href="{{ route('student.notifications.index') }}"
                class="text-xs font-bold text-blue-600 hover:text-blue-800 shrink-0">
                Lihat semua
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @foreach($unreadActivityNotifications as $notification)
                @php($data = $notification->data)
                <form action="{{ route('student.notifications.open', $notification->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left px-5 py-4 hover:bg-blue-50/40 transition flex items-start gap-3">
                        <span class="mt-1.5 w-2 h-2 rounded-full bg-blue-500 shrink-0"></span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-sm font-bold text-slate-800 truncate">
                                {{ $data['title'] ?? 'Kegiatan Baru' }}
                            </span>
                            <span class="block text-xs text-slate-600 mt-0.5 leading-relaxed">
                                {{ $data['message'] ?? '' }}
                            </span>
                            <span class="block text-[11px] text-slate-400 font-medium mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </span>
                        <span class="text-[11px] font-bold text-blue-600 shrink-0 mt-1">Lihat</span>
                    </button>
                </form>
            @endforeach
        </div>

        <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/60 text-right">
            <form action="{{ route('student.notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs font-bold text-slate-500 hover:text-slate-800 transition">
                    Tandai semua dibaca
                </button>
            </form>
        </div>
    </div>
@endif
