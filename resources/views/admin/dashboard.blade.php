@extends('layouts.app')

@section('title', 'Dashboard Pengelola')
@section('page_title', 'Dashboard Pengelola Asrama')

@section('content')
@php
    $defaultPesiarReturnTime = config('asrama.pesiar.max_return_time', '22:00');
@endphp

<div class="space-y-10">

    <!-- SECTION 1: PENGAJUAN MASUK / MENUNGGU PERSETUJUAN -->
    <div class="p-6 glass-card border-slate-200/80 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-yellow-500 rounded-full animate-pulse"></span>
                Pengajuan Masuk / Menunggu ACC
                <span class="ml-2 px-2.5 py-0.5 bg-yellow-50 border border-yellow-250 text-yellow-700 text-xs font-bold rounded-full">
                    {{ $pendingPermitsCount }}
                </span>
            </h2>

            <!-- Switch Tab Jenis Izin Pending -->
            <div class="flex p-1 bg-slate-100 rounded-xl border border-slate-200/60 w-full sm:w-72">
                <button type="button" onclick="switchPendingTab('pesiar')" id="tab-pending-pesiar"
                    class="flex-1 py-1.5 text-xs font-bold rounded-lg transition duration-200 text-white bg-blue-600 shadow-sm">
                    Izin Pesiar ({{ $pendingPesiar->total() }})
                </button>
                <button type="button" onclick="switchPendingTab('bermalam')" id="tab-pending-bermalam"
                    class="flex-1 py-1.5 text-xs font-bold rounded-lg transition duration-200 text-slate-500 hover:text-slate-800">
                    Izin Bermalam ({{ $pendingBermalam->total() }})
                </button>
            </div>
        </div>

        @include('admin.dashboard.partials.pending-pesiar')
        @include('admin.dashboard.partials.pending-bermalam')
    </div>

    <!-- SECTION 2: DAFTAR MAHASISWA SEDANG KELUAR -->
    <div class="p-6 glass-card border-slate-200/80 space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-3 border-b border-slate-200">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                <span class="w-2.5 h-2.5 bg-blue-500 rounded-full animate-pulse"></span>
                Mahasiswa Sedang Keluar (Izin Aktif)
                <span class="ml-2 px-2.5 py-0.5 bg-blue-50 border border-blue-200 text-blue-700 text-xs font-bold rounded-full">
                    {{ $activePermitsCount }}
                </span>
            </h2>

            <!-- Switch Tab Jenis Izin Aktif -->
            <div class="flex p-1 bg-slate-100 rounded-xl border border-slate-200/60 w-full sm:w-72">
                <button type="button" onclick="switchActiveTab('pesiar')" id="tab-active-pesiar"
                    class="flex-1 py-1.5 text-xs font-bold rounded-lg transition duration-200 text-white bg-blue-600 shadow-sm">
                    Izin Pesiar ({{ $activePesiar->total() }})
                </button>
                <button type="button" onclick="switchActiveTab('bermalam')" id="tab-active-bermalam"
                    class="flex-1 py-1.5 text-xs font-bold rounded-lg transition duration-200 text-slate-500 hover:text-slate-800">
                    Izin Bermalam ({{ $activeBermalam->total() }})
                </button>
            </div>
        </div>

        @include('admin.dashboard.partials.active-pesiar')
        @include('admin.dashboard.partials.active-bermalam')
    </div>

    @include('admin.dashboard.partials.history')

</div>

@include('admin.dashboard.partials.scripts')
@include('admin.dashboard.partials.modals')
@endsection
