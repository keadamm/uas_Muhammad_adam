<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>@yield('title', 'Dashboard') | Warisan Rasa Admin</title>
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
</head>
<body class="admin">

<aside id="sidebar">
    <a class="side-brand" href="{{ route('admin.dashboard') }}"><span class="mark"><i class="bi bi-cup-hot"></i></span>Warisan Rasa</a>

    <ul class="side-menu">
        <li class="group">Menu utama</li>
        <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="bi bi-speedometer2"></i>Dashboard</a></li>
        <li><a href="{{ route('admin.kuliner.index') }}" class="{{ request()->routeIs('admin.kuliner.*') && ! request()->routeIs('admin.kuliner.pdf') ? 'active' : '' }}"><i class="bi bi-shop"></i>Data Tempat Kuliner</a></li>
        <li class="group">Laporan</li>
        <li><a href="{{ route('admin.kuliner.pdf') }}" target="_blank"><i class="bi bi-file-earmark-pdf"></i>Export PDF</a></li>
        <li class="group">Situs</li>
        <li><a href="{{ route('home') }}" target="_blank"><i class="bi bi-box-arrow-up-right"></i>Lihat halaman depan</a></li>
    </ul>

    <div class="side-user">
        <div class="who">
            <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div><strong>{{ auth()->user()->name }}</strong><small>{{ '@'.auth()->user()->username }}</small></div>
        </div>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm py-2"><i class="bi bi-box-arrow-left me-1"></i>Keluar</button>
        </form>
    </div>
</aside>

<div class="admin-main">
    <header class="topbar">
        <button class="burger" id="burger" type="button" aria-label="Buka menu"><i class="bi bi-list fs-5"></i></button>
        <div>
            <h1>@yield('title', 'Dashboard')</h1>
            <div class="crumb">@yield('crumb', 'Panel admin')</div>
        </div>
    </header>

    <main class="admin-content">
        @yield('content')
    </main>

    <footer class="admin-footer">
        &copy; 2026 Warisan Rasa. Proyek UAS Rekayasa Web oleh Muhammad Adam (251011700637), kelas 03SIFM002, Universitas Pamulang.
    </footer>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
    // Sidebar versi ponsel
    const sidebar = document.getElementById('sidebar');
    document.getElementById('burger').addEventListener('click', (e) => { e.stopPropagation(); sidebar.classList.toggle('open'); });
    document.addEventListener('click', (e) => { if (!sidebar.contains(e.target)) sidebar.classList.remove('open'); });

    // Notifikasi sukses (redirect setelah CRUD)
    @if (session('success'))
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3200, timerProgressBar: true });
    @endif
</script>
@stack('scripts')
</body>
</html>
