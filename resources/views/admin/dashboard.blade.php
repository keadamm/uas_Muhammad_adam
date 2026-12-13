@extends('layouts.admin')
@section('title', 'Dashboard')
@section('crumb', 'Ringkasan data tempat kuliner')

@section('content')
<div class="welcome mb-4">
    <h2>Selamat datang, {{ auth()->user()->name }}</h2>
    <p>Kelola data tempat kuliner dan unduh laporannya dalam bentuk PDF.</p>
    <div class="mt-3 d-flex flex-wrap gap-2">
        <a href="{{ route('admin.kuliner.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i>Tambah data</a>
        <a href="{{ route('admin.kuliner.pdf') }}" target="_blank" class="btn btn-outline-light" style="border-radius:10px"><i class="bi bi-file-earmark-pdf me-1"></i>Export PDF</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico"><i class="bi bi-shop"></i></div><div><div class="num">{{ $total }}</div><div class="lbl">Total tempat kuliner</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico"><i class="bi bi-grid"></i></div><div><div class="num">{{ $jumlahJenis }}</div><div class="lbl">Jenis makanan</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico"><i class="bi bi-door-open"></i></div><div><div class="num">{{ $sedangBuka }}</div><div class="lbl">Sedang buka sekarang</div></div></div></div>
    <div class="col-sm-6 col-xl-3"><div class="stat"><div class="ico"><i class="bi bi-calendar-plus"></i></div><div><div class="num">{{ $bulanIni }}</div><div class="lbl">Ditambahkan bulan ini</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-head"><h2>Sebaran jenis makanan</h2></div>
            <div class="panel-body">
                @if ($distribusi->count())
                    <div style="max-width:320px;margin:auto"><canvas id="chartJenis" aria-label="Diagram sebaran jenis makanan" role="img"></canvas></div>
                @else
                    <p class="text-muted mb-0">Belum ada data.</p>
                @endif
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-head">
                <h2>Data terbaru</h2>
                <a href="{{ route('admin.kuliner.index') }}" class="btn btn-sm btn-outline-forest">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <tbody>
                    @forelse ($terbaru as $t)
                        <tr>
                            <td style="width:84px"><img class="thumb" src="{{ $t->gambar_url }}" alt="{{ $t->nama_tempat }}"></td>
                            <td><strong>{{ $t->nama_tempat }}</strong><br><small class="text-muted">{{ $t->alamat }}</small></td>
                            <td><span class="tag">{{ $t->jenis_makanan }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.kuliner.show', $t) }}" class="btn btn-sm btn-outline-forest btn-aksi" title="Detail"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    @empty
                        <tr><td class="text-center text-muted py-4">Belum ada data.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if ($distribusi->count())
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('chartJenis'), {
        type: 'doughnut',
        data: {
            labels: @json($distribusi->pluck('jenis_makanan')),
            datasets: [{
                data: @json($distribusi->pluck('total')),
                backgroundColor: ['#0F3B2E', '#D4B26A', '#1C6B52', '#A8833A', '#4C9A7E', '#E3C685', '#2E5B4D', '#7A5C1E', '#8FC1AE'],
                borderColor: '#fff', borderWidth: 3
            }]
        },
        options: { cutout: '62%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { family: 'Manrope' } } } } }
    });
</script>
@endif
@endpush
