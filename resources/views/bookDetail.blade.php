<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Book | {{ $book->judul }}</title>
    <link href="https://googleapis.com" rel="stylesheet">
    @vite(['resources/css/books/show.css'])
</head>

<body>

    <!-- Header & Navigasi -->
    <header>
        <div class="container nav-container">
            <a href="{{ url('/') }}" class="logo" style="text-decoration: none;">M-<span>Book</span></a>
            <nav>
                <ul>
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ route('books.public') }}" class="active">Katalog Buku</a></li>
                    @auth
                        <li>
                            <a
                                href="{{ Route::has('admin.index') ? route('admin.index') : (Route::has('books.index') ? route('books.index') : url('/admin')) }}">
                                Kelola Buku (Admin)
                            </a>
                        </li>
                    @endauth

                </ul>
            </nav>
            <a href="{{ route('books.public') }}" class="btn btn-outline-sm">&larr; Kembali ke Katalog</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-section">
        <div class="container">

            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <span class="badge">Detail Buku</span>
                    <h1>Informasi Lengkap Buku</h1>
                    <p class="subtitle">Rincian penerbitan, ketersediaan eksemplar, dan sinopsis lengkap buku pilihan
                        Anda.</p>
                </div>

                <!-- Otorisasi: Tombol Edit & Hapus HANYA muncul untuk Admin yang login -->
                <div class="header-actions" style="display: flex; gap: 10px; align-items: center;">
            @auth
    @php
        $bookId = $book->id ?? request()->route('id');
    @endphp

    <a href="{{ Route::has('admin.edit') ? route('admin.edit', $bookId) : (Route::has('books.edit') ? route('books.edit', $bookId) : url('/admin/' . $bookId . '/edit')) }}" 
       class="btn btn-secondary">
        Edit Data Buku
    </a>

    <form action="{{ Route::has('admin.destroy') ? route('admin.destroy', $bookId) : (Route::has('books.destroy') ? route('books.destroy', $bookId) : url('/admin/' . $bookId)) }}" 
          method="POST" 
          onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->judul }} secara permanen?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Hapus Buku</button>
    </form>
@else
    @if ($book->stok > 0)
        <span class="stock-badge stock-safe" style="padding: 8px 14px;">Siap Dipinjam di Perpustakaan</span>
    @else
        <span class="stock-badge stock-empty" style="padding: 8px 14px;">Sedang Dipinjam Semua</span>
    @endif
@endauth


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
                        <span class="status-label">Ketersediaan di Rak:</span>
                        @if ($book->stok > 5)
                            <span class="stock-badge stock-safe">Tersedia ({{ $book->stok }} Eksemplar)</span>
                        @elseif ($book->stok > 0)
                            <span class="stock-badge stock-low">Stok Terbatas ({{ $book->stok }} Eksemplar)</span>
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
                            Koleksi sejak: {{ $book->created_at ? $book->created_at->format('d M Y') : '-' }}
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
                            <span class="meta-label">Sisa Eksemplar</span>
                            <span class="meta-value">{{ $book->stok }} Eksemplar</span>
                        </div>
                    </div>

                    <!-- Sinopsis -->
                    <div class="synopsis-section">
                        <h3>Sinopsis Buku</h3>
                        <div class="synopsis-content">
                            @if ($book->sinopsis)
                                {!! nl2br(e($book->sinopsis)) !!}
                            @else
                                <p style="color: #64748b; font-style: italic;">Sinopsis untuk buku ini belum tersedia.
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

</body>

</html>
