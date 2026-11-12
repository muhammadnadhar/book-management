<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - Book Management System</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
            @vite(['resources/css/auth.css'])


</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Bagian Kiri: Form Register -->
            <div class="auth-form-section">
                <div class="badge-pill">Pendaftaran Anggota Baru</div>
                
                <h1 class="auth-title">Buat Akun Perpustakaan</h1>
                <p class="auth-subtitle">
                    Daftar sekarang untuk memesan hardcopy buku dan melacak riwayat bacaan Anda.
                </p>

                <!-- Menampilkan Pesan Error Validasi Laravel -->
                @if ($errors->any())
                    <div class="alert-error">
                        <ul style="margin-left: 16px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="auth-form">
                    @csrf

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            placeholder="Contoh: Boyd Will" 
                            required 
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            placeholder="nama@email.com" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Minimal 8 karakter" 
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            placeholder="Ulangi kata sandi" 
                            required
                        >
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Daftar Sekarang</button>
                        <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali ke Katalog</a>
                    </div>
                </form>

                <p class="auth-footer">
                    Sudah memiliki akun? <a href="{{ route('login') }}" class="link-bold">Masuk di Sini</a>
                </p>
            </div>

            <!-- Bagian Kanan: Visual Buku -->
            <div class="auth-visual-section">
                <div class="book-mockup">
                    <div class="book-border">
                        <span class="book-publisher">KEANGGOTAAN</span>
                        <h2 class="book-cover-title">READER<br><span>ACCESS</span></h2>
                        <div class="book-divider"></div>
                        <p class="book-author">Katalog Digital</p>
                    </div>
                </div>
                <p class="visual-caption">Dapatkan akses penuh peminjaman buku fisik dan koleksi terbaru 2026.</p>
            </div>
        </div>
    </div>

</body>
</html>
