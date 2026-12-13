@extends('layouts.admin')
@section('title', 'Tambah Tempat Kuliner')
@section('crumb', 'Panel admin / Data Tempat Kuliner / Tambah')

@section('content')
<div class="panel">
    <div class="panel-head"><h2>Formulir tambah data</h2></div>
    <div class="panel-body">
        @if ($errors->any())
            <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-1"></i>Data belum dapat disimpan. Periksa kembali isian yang ditandai merah.</div>
        @endif
        <form action="{{ route('admin.kuliner.store') }}" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @include('admin.kuliner._form')
        </form>
    </div>
</div>
@endsection
