@extends('layouts.admin')
@section('title', 'Ubah Tempat Kuliner')
@section('crumb', 'Panel admin / Data Tempat Kuliner / Ubah')

@section('content')
<div class="panel">
    <div class="panel-head">
        <h2>Ubah data {{ $tempat->kode_tempat }}</h2>
    </div>
    <div class="panel-body">
        @if ($errors->any())
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-1"></i>Perubahan belum dapat disimpan. Periksa kembali isian yang ditandai merah.</div>
        @endif
        <form action="{{ route('admin.kuliner.update', $tempat) }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf @method('PUT')
            @include('admin.kuliner._form')
        </form>
    </div>
</div>
@endsection
