@extends('layouts.admin')
@section('title', 'Data Tempat Kuliner')
@section('crumb', 'Panel admin / Data Tempat Kuliner')

@section('content')
<div class="panel">
    <div class="panel-head">
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.kuliner.create') }}" class="btn btn-gold"><i class="bi bi-plus-lg me-1"></i>Tambah Data</a>
            <a href="{{ route('admin.kuliner.pdf') }}" target="_blank" class="btn btn-forest"><i class="bi bi-file-earmark-pdf me-1"></i>Export PDF</a>
            <a href="{{ route('admin.kuliner.pdf', ['unduh' => 1]) }}" class="btn btn-outline-forest"><i class="bi bi-download me-1"></i>Unduh PDF</a>
        </div>
        <span class="text-muted">{{ $tempat->count() }} data tercatat</span>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table id="tabel" class="table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Tempat</th>
                        <th>Gambar</th>
                        <th>Nama Tempat</th>
                        <th>Alamat</th>
                        <th>Jenis Makanan</th>
                        <th>Jam Operasional</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($tempat as $t)
                    <tr>
                        <td></td>
                        <td class="kode" data-order="{{ $t->id_tempat }}">{{ $t->kode_tempat }}</td>
                        <td><img class="thumb" src="{{ $t->gambar_url }}" alt="{{ $t->nama_tempat }}" loading="lazy"></td>
                        <td><strong>{{ $t->nama_tempat }}</strong></td>
                        <td style="min-width:220px">{{ $t->alamat }}</td>
                        <td><span class="tag">{{ $t->jenis_makanan }}</span></td>
                        <td class="text-nowrap">
                            @if (!is_null($t->sedang_buka))<span class="dot {{ $t->sedang_buka ? 'buka' : 'tutup' }}" title="{{ $t->sedang_buka ? 'Buka sekarang' : 'Sedang tutup' }}"></span>@endif{{ $t->jam_operasional }}
                        </td>
                        <td class="text-center text-nowrap">
                            <a href="{{ route('admin.kuliner.show', $t) }}" class="btn btn-sm btn-outline-forest btn-aksi" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('admin.kuliner.edit', $t) }}" class="btn btn-sm btn-success btn-aksi" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.kuliner.destroy', $t) }}" method="POST" class="d-inline form-hapus" data-nama="{{ $t->nama_tempat }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger btn-aksi" title="Hapus"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        const tabel = $('#tabel').DataTable({
            language: { url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/id.json' },
            order: [],
            pageLength: 10,
            columnDefs: [
                { targets: [0, 2, 7], orderable: false, searchable: false }
            ]
        });

        // Penomoran otomatis mengikuti urutan & pencarian
        tabel.on('order.dt search.dt draw.dt', function () {
            tabel.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();

        // Konfirmasi hapus
        $('#tabel').on('submit', '.form-hapus', function (e) {
            e.preventDefault();
            const form = this;
            Swal.fire({
                title: 'Hapus data ini?',
                text: '"' + form.dataset.nama + '" akan dihapus permanen beserta gambarnya.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#c0453a',
                cancelButtonColor: '#64716B',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((r) => { if (r.isConfirmed) form.submit(); });
        });
    });
</script>
@endpush
