@extends('layouts.admin')
@section('title', 'Detail Tempat Kuliner')
@section('crumb', 'Panel admin / Data Tempat Kuliner / Detail')

@section('content')
<div class="panel">
    <div class="panel-head">
        <h2>{{ $tempat->nama_tempat }}</h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.kuliner.edit', $tempat) }}" class="btn btn-success"><i class="bi bi-pencil-square me-1"></i>Edit</a>
            <a href="{{ route('admin.kuliner.index') }}" class="btn btn-outline-forest"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        </div>
    </div>
    <div class="panel-body">
        <div class="row g-4">
            <div class="col-md-5 col-lg-4"><img class="detail-img" src="{{ $tempat->gambar_url }}" alt="{{ $tempat->nama_tempat }}"></div>
            <div class="col-md-7 col-lg-8">
                <dl class="dl row mb-0">
                    <div class="col-sm-6"><dt>ID Tempat</dt><dd class="kode">{{ $tempat->kode_tempat }}</dd></div>
                    <div class="col-sm-6"><dt>Jenis Makanan</dt><dd><span class="tag">{{ $tempat->jenis_makanan }}</span></dd></div>
                    <div class="col-12"><dt>Alamat</dt><dd>{{ $tempat->alamat }}</dd></div>
                    <div class="col-sm-6"><dt>Jam Operasional</dt>
                        <dd>
                            @if (!is_null($tempat->sedang_buka))<span class="dot {{ $tempat->sedang_buka ? 'buka' : 'tutup' }}"></span>@endif{{ $tempat->jam_operasional }}
                            @if (!is_null($tempat->sedang_buka))<small class="text-muted">({{ $tempat->sedang_buka ? 'buka sekarang' : 'sedang tutup' }})</small>@endif
                        </dd>
                    </div>
                    <div class="col-sm-6"><dt>Terakhir diperbarui</dt><dd>{{ $tempat->updated_at?->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</dd></div>
                    <div class="col-12"><dt>Deskripsi</dt><dd>{{ $tempat->deskripsi ?: 'Belum ada deskripsi.' }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
