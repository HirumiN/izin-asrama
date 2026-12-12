@extends('layouts.app')

@section('title', 'Buat Kegiatan Baru')
@section('page_title', 'Buat Kegiatan Baru')

@section('content')
    @include('admin.activities.partials.form', [
        'activity' => null,
        'action' => route('admin.activities.store'),
        'method' => 'POST',
        'submitLabel' => 'Simpan Kegiatan',
    ])
@endsection
