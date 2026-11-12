<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Management Book - Master the Art of Leadership</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://googleapis.com" rel="stylesheet">

    @vite(['resources/css/index.css'])

</head>

<body>

    <header>
        <div class="container nav-container">
            <a href="{{ url('/') }}" class="logo" style="text-decoration: none;">M-<span>Book</span></a>

            <nav>
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    {{-- <li><a href="#about">Tentang Buku</a></li>
                <li><a href="#testimonials">Testimoni</a></li> --}}
                    @auth
                        @if (Route::has('admin.index'))
                            <li><a href="{{ route('admin.index') }}" class="nav-admin-link">Kelola Buku (Admin)</a></li>
                        @elseif (Route::has('books.index'))
                            <li><a href="{{ route('books.index') }}" class="nav-admin-link">Kelola Buku (Admin)</a></li>
                        @else
                            <li><a href="{{ url('/admin') }}" class="nav-admin-link">Kelola Buku (Admin)</a></li>
                        @endif
                    @endauth
                </ul>
            </nav>

            <!-- Area Tombol Aksi Kanan (User & Admin) -->
            <div class="header-actions">
                <a href="{{ route('books.public') }}" class="btn btn-secondary">Lihat Buku</a>

                @auth
                    <a href="{{ Route::has('admin.index') ? route('admin.index') : (Route::has('books.index') ? route('books.index') : url('/admin')) }}"
                        class="btn btn-primary btn-sm">
                        Dashboard Admin
                    </a>

                    @if (Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn btn-outline-sm">Keluar</button>
                        </form>
                    @endif
                @else
                    <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn btn-outline-sm">
                        Admin
                    </a>
                @endauth

            </div>
        </div>
    </header>


    <section id="home" class="hero">
        <div class="container hero-container">
            <div class="hero-text">
                <span class="badge">Buku Terlaris 2026</span>
                <h1>Management Book</h1>
                <p class="subtitle">Panduan Esensial Mengelola Tim, Meningkatkan Produktivitas, dan Menjadi Pemimpin
                    yang Efektif di Era Modern.</p>
                <p class="author">Oleh: <strong>John Doe, MBA</strong></p>
                <div class="hero-buttons">
                    <a href="#buy" class="btn btn-primary">Dapatkan Hardcopy</a>
                    <a href="#preview" class="btn btn-outline">Baca Sampel Gratis</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="book-mockup">
                    <div class="book-cover">
                        <h3>MANAGEMENT</h3>
                        <p>BOOK</p>
                        <div class="cover-line"></div>
                        <span class="cover-author">John Doe</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</body>

</html>
