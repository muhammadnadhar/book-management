<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Book Management System</title>
    <link rel="preconnect" href="https://googleapis.com">
    <link rel="preconnect" href="https://gstatic.com" crossorigin>
    <link href="https://googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/auth.css'])
</head>
<body>

    <div class="auth-wrapper">
        <div class="auth-card">
            <!-- Bagian Kiri: Form Login -->
            <div class="auth-form-section">
                <div class="badge-pill">Portal Perpustakaan & Katalog</div>
                
                <h1 class="auth-title">Selamat Datang Kembali</h1>
                <p class="auth-subtitle">
                    Masuk ke akun Anda untuk mengelola katalog buku, meminjam hardcopy, atau mengakses dashboard admin.
                </p>

                 @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="/login" method="POST" class="auth-form">
                    <!-- Tambahkan @csrf jika digunakan di Laravel Blade -->

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            placeholder="nama@email.com" 
                            required 
                            autofocus
                        >
                    </div>

                    <div class="form-group">
                        <div class="label-row">
                            <label for="password">Kata Sandi</label>
                            <a href="/forgot-password" class="link-subtle">Lupa kata sandi?</a>
                        </div>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Masukkan kata sandi" 
                            required
                        >
                    </div>

                    <div class="form-remember">
                        <label class="checkbox-container">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">Masuk ke Sistem</button>
                        <a href="/" class="btn-secondary">Kembali ke Katalog</a>
                    </div>
                </form>

                <p class="auth-footer">
                    Belum memiliki akun anggota? <a href="/register" class="link-bold">Daftar Sekarang</a>
                </p>
            </div>

            <!-- Bagian Kanan: Visual Buku (Senada dengan UI Utama) -->
            <div class="auth-visual-section">
                <div class="book-mockup">
                    <div class="book-border">
                        <span class="book-publisher">SISTEM KATALOG</span>
                        <h2 class="book-cover-title">BOOK<br><span>MANAGEMENT</span></h2>
                        <div class="book-divider"></div>
                        <p class="book-author">Akses Terpadu</p>
                    </div>
                </div>
                <p class="visual-caption">Kelola inventaris, metadata penerbitan, dan peminjaman dalam satu platform.</p>
            </div>
        </div>
    </div>

</body>
</html>
