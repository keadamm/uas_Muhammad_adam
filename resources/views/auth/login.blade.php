<!DOCTYPE html>
<html lang="id">
<head>
    @include('layouts.head')
    <title>Masuk | Warisan Rasa</title>
    <link href="{{ asset('css/theme.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.min.css" rel="stylesheet">
</head>
<body>
<div class="auth">
    <aside class="auth-visual" style="--bg-img:url('{{ asset('uploads/kuliner/sekar-kencana.jpg') }}')">
        <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2 text-white">
            <span class="brand-mark"><i class="bi bi-cup-hot"></i></span>
            <span class="display fs-3 fw-bold">Warisan Rasa</span>
        </a>
        <div>
            <h2 class="display">Kelola koleksi kuliner dari satu meja kerja.</h2>
            <p class="mt-3">Masuk untuk menambah, mengubah, dan mengekspor data tempat kuliner.</p>
        </div>
        <small class="text-white-50">Rekayasa Web | Sistem Informasi, Universitas Pamulang</small>
    </aside>

    <main class="auth-panel">
        <div class="auth-box">
            <h1 class="display">Selamat datang</h1>
            <p class="text-muted mb-4">Masukkan username dan password untuk membuka panel admin.</p>

            <form method="POST" action="{{ route('login.proses') }}" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror" autocomplete="username" autofocus required>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <div class="input-group has-validation">
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" autocomplete="current-password" required>
                        <button class="btn" type="button" id="togglePw" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya di perangkat ini</label>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">Masuk</button>
            </form>

            <div class="demo-hint mt-4">
                Akun uji coba: username <code>admin</code>, password <code>admin123</code>
            </div>
            <p class="text-center mt-4 mb-0"><a href="{{ route('home') }}" class="text-decoration-none"><i class="bi bi-arrow-left me-1"></i>Kembali ke halaman depan</a></p>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
<script>
    document.getElementById('togglePw').addEventListener('click', function () {
        const f = document.getElementById('password');
        const tampil = f.type === 'password';
        f.type = tampil ? 'text' : 'password';
        this.innerHTML = tampil ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
    @if (session('success'))
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 3000, timerProgressBar: true });
    @endif
</script>
</body>
</html>
