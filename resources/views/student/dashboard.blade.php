@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard Mahasiswa')

@section('content')
@include('partials.flash')

<div class="space-y-8">
    @include('student.dashboard.partials.notifications')

    <!-- Konten Utama: Pengajuan & Status Izin Aktif -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Kolom Kiri: Form atau Status Aktif -->
        <div class="lg:col-span-2 space-y-6">
            @include('student.dashboard.partials.permit-panel')
        </div>

        @include('student.dashboard.partials.sidebar')

    </div>

    @include('student.dashboard.partials.history')
    @include('student.dashboard.partials.activity-history')
</div>

@include('student.dashboard.partials.return-modal')
@include('student.dashboard.partials.scripts')
@endsection
