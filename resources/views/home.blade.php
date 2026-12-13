<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>Warisan Rasa | Direktori Tempat Kuliner Pilihan</title>
    <meta name="description" content="Direktori tempat kuliner pilihan di Tangerang Selatan: alamat, jenis makanan, dan jam operasional.">
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
</head>
<body>

{{-- ============ NAVBAR ============ --}}
<nav class="navbar navbar-expand-lg luxe-nav fixed-top" id="nav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><span class="brand-mark"><i class="bi bi-cup-hot"></i></span>Warisan Rasa</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item"><a class="nav-link" href="#koleksi">Koleksi</a></li>
                <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                    @auth
                        <a class="btn btn-gold btn-sm px-4" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                    @else
                        <a class="btn btn-gold btn-sm px-4" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-1"></i>Masuk Admin</a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ============ HERO ============ --}}
@php
    $gbr = fn ($i) => optional($unggulan->get($i))->gambar_url ?? asset('images/placeholder.jpg');
@endphp
<header class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="hero-tag">Direktori tempat makan pilihan</span>
                <h1>Cari meja yang layak diingat.</h1>
                <p class="lead">Dari warung berbumbu pekat hingga ruang makan bercahaya lilin, kami mencatat alamat, jenis hidangan, dan jam buka agar perjalanan kuliner Anda tidak sia-sia.</p>
                <form class="hero-search" method="GET" action="{{ route('home') }}#koleksi" role="search">
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, alamat, atau jenis makanan" aria-label="Cari tempat kuliner">
                    <button class="btn btn-gold" type="submit">Cari</button>
                </form>
            </div>
            <div class="col-lg-6">
                <div class="collage">
                    <div class="arch"><img src="{{ $gbr(0) }}" alt="Hidangan unggulan"></div>
                    <div class="orb"><img src="{{ $gbr(1) }}" alt="Hidangan pilihan"></div>
                    <div class="seal"><b>{{ $total }}</b>tempat kuliner<br>tercatat</div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="strip">
    <div class="container">
        <div class="row">
            <div class="col-md-4 item"><i class="bi bi-geo-alt"></i> Alamat lengkap dan tautan peta</div>
            <div class="col-md-4 item"><i class="bi bi-clock-history"></i> Jam operasional dan status buka</div>
            <div class="col-md-4 item"><i class="bi bi-grid"></i> {{ $jenisList->count() }} jenis hidangan dalam koleksi</div>
        </div>
    </div>
</div>

{{-- ============ KOLEKSI ============ --}}
<section class="section" id="koleksi">
    <div class="container">
        <div class="section-head">
            <h2>Koleksi tempat kuliner</h2>
            <p>Pilih jenis hidangan atau gunakan kolom pencarian untuk menyaring daftar.</p>
        </div>

        <div class="chips">
            <a class="chip {{ $jenis === '' ? 'active' : '' }}" href="{{ route('home', array_filter(['q' => $q])) }}#koleksi">Semua</a>
            @foreach ($jenisList as $j)
                <a class="chip {{ $jenis === $j ? 'active' : '' }}" href="{{ route('home', array_filter(['q' => $q, 'jenis' => $j])) }}#koleksi">{{ $j }}</a>
            @endforeach
        </div>

        @if ($q !== '' || $jenis !== '')
            <p class="text-muted mb-4">
                Menampilkan {{ $tempat->total() }} hasil
                @if ($q !== '') untuk kata kunci <strong>{{ $q }}</strong> @endif
                @if ($jenis !== '') pada jenis <strong>{{ $jenis }}</strong> @endif
                &nbsp;<a href="{{ route('home') }}#koleksi">Atur ulang</a>
            </p>
        @endif

        @if ($tempat->count())
            <div class="row g-4">
                @foreach ($tempat as $t)
                    <div class="col-md-6 col-xl-4">
                        <article class="place-card">
                            <div class="place-media">
                                <img loading="lazy" src="{{ $t->gambar_url }}" alt="{{ $t->nama_tempat }}">
                                <span class="place-tag">{{ $t->jenis_makanan }}</span>
                                @if (!is_null($t->sedang_buka))
                                    <span class="place-status {{ $t->sedang_buka ? 'buka' : 'tutup' }}">{{ $t->sedang_buka ? 'Buka' : 'Tutup' }}</span>
                                @endif
                            </div>
                            <div class="place-body">
                                <h3>{{ $t->nama_tempat }}</h3>
                                <p class="place-meta"><i class="bi bi-geo-alt-fill"></i><span>{{ $t->alamat }}</span></p>
                                <p class="place-meta"><i class="bi bi-clock-fill"></i><span>{{ $t->jam_operasional }}</span></p>
                                <button type="button" class="place-link" data-bs-toggle="modal" data-bs-target="#detailModal"
                                    data-kode="{{ $t->kode_tempat }}"
                                    data-nama="{{ $t->nama_tempat }}"
                                    data-alamat="{{ $t->alamat }}"
                                    data-jenis="{{ $t->jenis_makanan }}"
                                    data-jam="{{ $t->jam_operasional }}"
                                    data-deskripsi="{{ $t->deskripsi }}"
                                    data-gambar="{{ $t->gambar_url }}">Lihat detail</button>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-5">{{ $tempat->links() }}</div>
        @else
            <div class="empty">
                <i class="bi bi-search fs-1 d-block mb-2"></i>
                Tidak ada tempat kuliner yang cocok dengan pencarian Anda.
            </div>
        @endif
    </div>
</section>

{{-- ============ TENTANG ============ --}}
<section class="section about" id="tentang">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <h2 class="display text-white" style="font-size:clamp(2rem,4vw,3rem)">Dikurasi dengan teliti, dikelola dengan rapi.</h2>
                <p class="mt-3">Setiap data tempat kuliner dicatat oleh admin melalui panel khusus yang dilindungi login, lengkap dengan gambar, alamat, jenis makanan, dan jam operasional.</p>
                <div class="rule"><a href="{{ route('login') }}" class="btn btn-ghost">Masuk ke panel admin</a></div>
            </div>
            <div class="col-lg-7">
                <div class="row">
                    <div class="col-md-6 feature"><i class="bi bi-shield-lock"></i><div><h4>Panel admin terkunci</h4><p>Pengelolaan data hanya dapat dibuka setelah login dengan username dan password.</p></div></div>
                    <div class="col-md-6 feature"><i class="bi bi-pencil-square"></i><div><h4>CRUD lengkap</h4><p>Tambah, lihat, ubah, dan hapus data dengan validasi input di setiap formulir.</p></div></div>
                    <div class="col-md-6 feature"><i class="bi bi-table"></i><div><h4>Tabel interaktif</h4><p>Pencarian, pengurutan, dan paginasi memakai DataTables.</p></div></div>
                    <div class="col-md-6 feature"><i class="bi bi-file-earmark-pdf"></i><div><h4>Laporan PDF</h4><p>Seluruh data dapat diekspor menjadi laporan PDF yang siap dicetak.</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ FOOTER ============ --}}
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <h5>Warisan Rasa</h5>
                <p class="mb-0">Direktori tempat kuliner pilihan di Tangerang Selatan. Aplikasi web Laravel untuk Ujian Akhir Semester mata kuliah Rekayasa Web.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h5>Navigasi</h5>
                <ul class="list-unstyled mb-0">
                    <li><a href="#koleksi">Koleksi</a></li>
                    <li><a href="#tentang">Tentang</a></li>
                    <li><a href="{{ route('login') }}">Masuk admin</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h5>Penyusun</h5>
                <p class="mb-0">Muhammad Adam<br>NIM 251011700637<br>Kelas 03SIFM002<br>Sistem Informasi, Universitas Pamulang</p>
            </div>
        </div>
        <div class="copy">&copy; 2026 Warisan Rasa. Seluruh hak cipta dilindungi.</div>
    </div>
</footer>

{{-- ============ MODAL DETAIL ============ --}}
<div class="modal fade" id="detailModal" tabindex="-1" aria-labelledby="mNama" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="row g-0">
                <div class="col-md-5 modal-media"><img id="mGambar" src="" alt=""></div>
                <div class="col-md-7 modal-body-luxe position-relative">
                    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    <span class="badge rounded-pill text-bg-dark mb-2" id="mJenis"></span>
                    <h3 id="mNama" class="mb-3"></h3>
                    <p class="text-muted" id="mDeskripsi"></p>
                    <p class="mb-1"><i class="bi bi-geo-alt-fill text-warning me-2"></i><span id="mAlamat"></span></p>
                    <p><i class="bi bi-clock-fill text-warning me-2"></i><span id="mJam"></span></p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a id="mPeta" class="btn btn-gold" target="_blank" rel="noopener"><i class="bi bi-map me-1"></i>Buka di peta</a>
                        <span class="text-muted small align-self-center" id="mKode"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Navbar menjadi solid saat halaman digulir
    const nav = document.getElementById('nav');
    const cekScroll = () => nav.classList.toggle('scrolled', window.scrollY > 40);
    cekScroll(); window.addEventListener('scroll', cekScroll, { passive: true });

    // Isi modal detail dari atribut data-*
    document.getElementById('detailModal').addEventListener('show.bs.modal', (e) => {
        const d = e.relatedTarget.dataset;
        document.getElementById('mGambar').src = d.gambar;
        document.getElementById('mGambar').alt = d.nama;
        document.getElementById('mJenis').textContent = d.jenis;
        document.getElementById('mNama').textContent = d.nama;
        document.getElementById('mDeskripsi').textContent = d.deskripsi || 'Belum ada deskripsi untuk tempat ini.';
        document.getElementById('mAlamat').textContent = d.alamat;
        document.getElementById('mJam').textContent = d.jam;
        document.getElementById('mKode').textContent = d.kode;
        document.getElementById('mPeta').href = 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent(d.nama + ' ' + d.alamat);
    });
</script>
</body>
</html>
