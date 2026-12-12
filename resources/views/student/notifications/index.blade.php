@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')

@section('content')
@include('partials.flash')

<div class="max-w-3xl mx-auto space-y-6">
    <div class="glass-card p-5 border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2.5 bg-blue-50 border border-blue-100 text-blue-600 rounded-xl shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
            <div>
                <h2 class="text-sm font-bold text-slate-800">Notifikasi Kegiatan</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    @if($unreadCount > 0)
                        Kamu memiliki <strong class="text-blue-700">{{ $unreadCount }}</strong> notifikasi yang belum dibaca.
                    @else
                        Semua notifikasi sudah dibaca.
                    @endif
                </p>
            </div>
        </div>

        @if($unreadCount > 0)
            <form action="{{ route('student.notifications.read-all') }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit"
                    class="w-full sm:w-auto px-4 py-2 bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                    Tandai semua dibaca
                </button>
            </form>
        @endif
    </div>

    @if($notifications->isEmpty())
        <div class="glass-card p-12 text-center border-slate-200/80">
            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-3 border border-slate-200">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-slate-400">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
            <p class="text-sm font-semibold text-slate-500">Belum ada notifikasi.</p>
            <p class="text-xs text-slate-400 mt-1">Notifikasi akan muncul saat pengelola membuat kegiatan baru.</p>
        </div>
    @else
        <div class="space-y-3">
            @foreach($notifications as $notification)
                @php($data = $notification->data)
                <form action="{{ route('student.notifications.open', $notification->id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-full text-left glass-card p-5 border {{ $notification->read_at ? 'border-slate-200/80 opacity-80' : 'border-blue-200 bg-blue-50/40' }} shadow-sm hover:border-blue-300 hover:shadow-md transition flex items-start gap-3">
                        <span class="mt-1.5 w-2 h-2 rounded-full {{ $notification->read_at ? 'bg-slate-300' : 'bg-blue-500' }} shrink-0"></span>
                        <span class="min-w-0 flex-1">
                            <span class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-bold text-slate-800">
                                    {{ $data['title'] ?? 'Notifikasi Kegiatan' }}
                                </span>
                                @if(! $notification->read_at)
                                    <span class="px-2 py-0.5 bg-blue-100 border border-blue-200 text-blue-700 text-[10px] font-bold rounded-md uppercase tracking-wide">
                                        Baru
                                    </span>
                                @endif
                            </span>
                            <span class="block text-xs text-slate-600 mt-1 leading-relaxed">
                                {{ $data['message'] ?? '' }}
                            </span>
                            @if(! empty($data['description']))
                                <span class="block text-xs text-slate-500 mt-1 italic">
                                    {{ $data['description'] }}
                                </span>
                            @endif
                            <span class="block text-[11px] text-slate-400 font-medium mt-2">
                                {{ $notification->created_at->translatedFormat('d F Y, H:i') }} WIB
                            </span>
                        </span>
                        <span class="text-[11px] font-bold text-blue-600 shrink-0 mt-1">Lihat</span>
                    </button>
                </form>
            @endforeach
        </div>

        <div class="pt-2">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
