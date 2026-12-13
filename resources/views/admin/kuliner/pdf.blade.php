<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Tempat Kuliner</title>
    <style>
        @page { margin: 90px 36px 60px 36px; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #16201C; }
        header { position: fixed; top: -72px; left: 0; right: 0; height: 64px; border-bottom: 3px solid #D4B26A; }
        header .brand { font-size: 20px; font-weight: bold; color: #0F3B2E; letter-spacing: .5px; }
        header .sub { font-size: 9px; color: #64716B; margin-top: 3px; }
        header .right { position: absolute; right: 0; top: 0; text-align: right; font-size: 9px; color: #64716B; line-height: 1.5; }
        footer { position: fixed; bottom: -40px; left: 0; right: 0; height: 28px; border-top: 1px solid #DFE5DD; font-size: 8px; color: #64716B; padding-top: 6px; }
        footer .page { position: absolute; right: 0; top: 6px; }
        footer .page:after { content: "Halaman " counter(page); }
        h1 { font-size: 15px; margin: 0 0 4px; color: #0F3B2E; }
        .meta { color: #64716B; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #0F3B2E; color: #D4B26A; text-align: left; padding: 7px 6px; font-size: 9px; }
        td { padding: 6px; border-bottom: 1px solid #DFE5DD; vertical-align: middle; }
        tr:nth-child(even) td { background: #F6F8F5; }
        .c { text-align: center; }
        .kode { font-weight: bold; color: #0F3B2E; white-space: nowrap; }
        .nama { font-weight: bold; }
        img.t { width: 62px; height: 46px; }
        .ringkas { margin-top: 12px; font-size: 10px; }
        .kosong { text-align: center; padding: 24px; color: #64716B; }
    </style>
</head>
<body>
<header>
    <div class="brand">WARISAN RASA</div>
    <div class="sub">Direktori Tempat Kuliner | Proyek UAS Rekayasa Web, Universitas Pamulang</div>
    <div class="right">Dicetak: {{ $tanggalCetak }}<br>Oleh: {{ $dicetakOleh }}</div>
</header>
<footer>
    Muhammad Adam | NIM 251011700637 | Kelas 03SIFM002 | Sistem Informasi
    <span class="page"></span>
</footer>

<main>
    <h1>Laporan Data Tempat Kuliner</h1>
    <div class="meta">Seluruh data yang telah diinput pada sistem. Total {{ $tempat->count() }} tempat.</div>

    <table>
        <thead>
            <tr>
                <th class="c" style="width:4%">No</th>
                <th style="width:8%">ID Tempat</th>
                <th class="c" style="width:9%">Gambar</th>
                <th style="width:19%">Nama Tempat</th>
                <th style="width:30%">Alamat</th>
                <th style="width:14%">Jenis Makanan</th>
                <th style="width:16%">Jam Operasional</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($tempat as $i => $t)
            @php
                $berkas = $t->gambar ? public_path('uploads/kuliner/'.$t->gambar) : null;
                $bisaTampil = $berkas && file_exists($berkas) && in_array(strtolower(pathinfo($berkas, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png']);
            @endphp
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td class="kode">{{ $t->kode_tempat }}</td>
                <td class="c">@if ($bisaTampil)<img class="t" src="{{ $berkas }}" alt="">@else - @endif</td>
                <td class="nama">{{ $t->nama_tempat }}</td>
                <td>{{ $t->alamat }}</td>
                <td>{{ $t->jenis_makanan }}</td>
                <td>{{ $t->jam_operasional }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="kosong">Belum ada data tempat kuliner.</td></tr>
        @endforelse
        </tbody>
    </table>
</main>
</body>
</html>
