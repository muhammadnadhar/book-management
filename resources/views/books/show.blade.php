<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Book | Detail Buku - {{ $book->judul }}</title>
    <link href="https://googleapis.com" rel="stylesheet">
           @vite(["resources/css/books/show.css"])

</head>
<body>

    <!-- Header & Navigasi -->
    <header>
        <div class="container nav-container">
            <a href="{{ url('/') }}" class="logo" style="text-decoration: none;">M-<span>Book</span></a>
            <nav>
                <ul>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ route('books.index') }}" class="active">Kelola Buku</a></li>
                    <li><a href="#kategori">Kategori</a></li>
                    <li><a href="#laporan">Laporan Stok</a></li>
                </ul>
            </nav>
            <a href="{{ route('books.index') }}" class="btn btn-outline-sm">&larr; Kembali ke Daftar</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-section">
        <div class="container">

            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <span class="badge">Detail Katalog</span>
                    <h1>Informasi Lengkap Buku</h1>
                    <p class="subtitle">Rincian metadata penerbitan, status ketersediaan stok, dan sinopsis buku.</p>
                </div>
                <div class="header-actions" style="display: flex; gap: 10px;">
                    <a href="{{ route('books.edit', $book) }}" class="btn btn-secondary">Edit Data Buku</a>
                    <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->judul }} secara permanen?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Buku</button>
                    </form>
                </div>
            </div>

            <!-- Card Detail Buku -->
            <div class="detail-card">

                <!-- Kolom Kiri: Mockup Sampul & Status Stok -->
                <div class="detail-cover-section">
                    <div class="book-mockup-detail">
                        <div class="book-cover-detail">
                            <span class="detail-publisher-tag">{{ strtoupper($book->penerbit) }}</span>
                            <h3>{{ strtoupper($book->judul) }}</h3>
                            <div class="cover-line-detail"></div>
                            <p class="cover-author-detail">{{ $book->penulis }}</p>
                            <span class="detail-year-tag">{{ $book->tahun_terbit }}</span>
                        </div>
                    </div>

                    <div class="stock-status-box">
                        <span class="status-label">Status Inventaris:</span>
                        @if ($book->stok > 5)
                            <span class="stock-badge stock-safe">Tersedia ({{ $book->stok }} Eksemplar)</span>
                        @elseif ($book->stok > 0)
                            <span class="stock-badge stock-low">Stok Menipis ({{ $book->stok }} Eksemplar)</span>
                        @else
                            <span class="stock-badge stock-empty">Stok Habis (0 Eksemplar)</span>
                        @endif
                    </div>
                </div>

                <!-- Kolom Kanan: Metadata & Sinopsis -->
                <div class="detail-info-section">
                    <div class="isbn-header">
                        <span class="isbn-badge">ISBN: {{ $book->isbn }}</span>
                        <span class="timestamp-text">
                            Ditambahkan: {{ $book->created_at ? $book->created_at->format('d M Y') : '-' }}
                        </span>
                    </div>

                    <h2 class="detail-book-title">{{ $book->judul }}</h2>
                    <p class="detail-book-author">Karya <strong>{{ $book->penulis }}</strong></p>

                    <!-- Grid Metadata 2x2 -->
                    <div class="meta-grid">
                        <div class="meta-item">
                            <span class="meta-label">Penerbit</span>
                            <span class="meta-value">{{ $book->penerbit }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Tahun Terbit</span>
                            <span class="meta-value">{{ $book->tahun_terbit }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Nomor ISBN</span>
                            <span class="meta-value">{{ $book->isbn }}</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">Jumlah Stok</span>
                            <span class="meta-value">{{ $book->stok }} Eksemplar</span>
                        </div>
                    </div>

                    <!-- Sinopsis -->
                    <div class="synopsis-section">
                        <h3>Sinopsis Buku</h3>
                        <div class="synopsis-content">
                            {!! nl2br(e($book->sinopsis)) !!}
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

</body>
</html>
