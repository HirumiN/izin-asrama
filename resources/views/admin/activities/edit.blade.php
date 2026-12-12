@extends('layouts.app')

@section('title', 'Edit Kegiatan')
@section('page_title', 'Edit Kegiatan')

@section('content')
    @include('admin.activities.partials.form', [
        'activity' => $activity,
        'action' => route('admin.activities.update', $activity),
        'method' => 'PUT',
        'submitLabel' => 'Simpan Perubahan',
    ])
@endsection
