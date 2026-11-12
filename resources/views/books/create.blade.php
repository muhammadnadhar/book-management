<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Book | Tambah Koleksi Buku</title>
    <!-- Font Inter -->
    <link href="https://googleapis.com" rel="stylesheet">
            @vite(["resources/css/books/write.css"])

</head>
<body>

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
                    <span class="badge">Inventaris Baru</span>
                    <h1>Tambah Koleksi Buku</h1>
                    <p class="subtitle">Lengkapi metadata ISBN, penerbitan, stok awal, dan sinopsis buku baru.</p>
                </div>
            </div>

            <!-- Grid Layout: Form di Kiri, Live Mockup Preview di Kanan -->
            <div class="create-grid">

                <!-- Kolom Kiri: Form Input -->
                <div class="form-card">
                    <form action="{{ route('books.store') }}" method="POST">
                        @csrf

                        <!-- Baris 1: ISBN & Tahun Terbit -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="isbn">Nomor ISBN <span class="required">*</span></label>
                                <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}"
                                       placeholder="Contoh: 978-602-03-8591-6"
                                       class="form-control @error('isbn') is-invalid @enderror" required>
                                @error('isbn')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                                <input type="number" id="tahun_terbit" name="tahun_terbit"
                                       value="{{ old('tahun_terbit', date('Y')) }}"
                                       min="1800" max="{{ date('Y') + 1 }}"
                                       oninput="updatePreview()"
                                       class="form-control @error('tahun_terbit') is-invalid @enderror" required>
                                @error('tahun_terbit')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Baris 2: Judul Buku -->
                        <div class="form-group">
                            <label for="judul">Judul Buku <span class="required">*</span></label>
                            <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                                   placeholder="Masukkan judul lengkap buku"
                                   oninput="updatePreview()"
                                   class="form-control @error('judul') is-invalid @enderror" required>
                            @error('judul')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Baris 3: Penulis & Penerbit -->
                        <div class="form-row">
                            <div class="form-group">
                                <label for="penulis">Nama Penulis <span class="required">*</span></label>
                                <input type="text" id="penulis" name="penulis" value="{{ old('penulis') }}"
                                       placeholder="Nama lengkap penulis"
                                       oninput="updatePreview()"
                                       class="form-control @error('penulis') is-invalid @enderror" required>
                                @error('penulis')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="penerbit">Penerbit <span class="required">*</span></label>
                                <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}"
                                       placeholder="Nama perusahaan penerbit"
                                       oninput="updatePreview()"
                                       class="form-control @error('penerbit') is-invalid @enderror" required>
                                @error('penerbit')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <!-- Baris 4: Stok -->
                        <div class="form-group">
                            <label for="stok">Jumlah Stok Awal (Eksemplar) <span class="required">*</span></label>
                            <input type="number" id="stok" name="stok" value="{{ old('stok', 1) }}"
                                   min="0" placeholder="0"
                                   class="form-control @error('stok') is-invalid @enderror" required>
                            @error('stok')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Baris 5: Sinopsis -->
                        <div class="form-group">
                            <label for="sinopsis">Sinopsis / Ringkasan Buku <span class="required">*</span></label>
                            <textarea id="sinopsis" name="sinopsis" rows="5"
                                      placeholder="Tuliskan ringkasan cerita atau gambaran umum isi buku..."
                                      class="form-control @error('sinopsis') is-invalid @enderror" required>{{ old('sinopsis') }}</textarea>
                            @error('sinopsis')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tombol Submit & Batal -->
                        <div class="form-actions">
                            <a href="{{ route('books.index') }}" class="btn btn-cancel">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Data Buku</button>
                        </div>
                    </form>
                </div>

                <!-- Kolom Kanan: Live Preview Sampul Buku (Mengadaptasi CSS Mockup Anda) -->
                <div class="preview-sidebar">
                    <div class="preview-card">
                        <div class="preview-header">Pratinjau Sampul</div>

                        <div class="book-mockup-sm">
                            <div class="book-cover-sm">
                                <span class="preview-publisher" id="prevPublisher">PENERBIT M-BOOK</span>
                                <h3 id="prevJudul">JUDUL BUKU ANDA</h3>
                                <div class="cover-line-sm"></div>
                                <p class="cover-author-sm" id="prevPenulis">Nama Penulis</p>
                                <span class="preview-year" id="prevTahun">{{ date('Y') }}</span>
                            </div>
                        </div>

                        <p class="preview-note">
                            Tampilan di atas adalah simulasi visual metadata buku yang sedang Anda masukkan.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <script>
        function updatePreview() {
            const judul = document.getElementById('judul').value.trim();
            const penulis = document.getElementById('penulis').value.trim();
            const penerbit = document.getElementById('penerbit').value.trim();
            const tahun = document.getElementById('tahun_terbit').value.trim();

            document.getElementById('prevJudul').textContent = judul ? judul.toUpperCase() : 'JUDUL BUKU ANDA';
            document.getElementById('prevPenulis').textContent = penulis ? penulis : 'Nama Penulis';
            document.getElementById('prevPublisher').textContent = penerbit ? penerbit.toUpperCase() : 'PENERBIT M-BOOK';
            document.getElementById('prevTahun').textContent = tahun ? tahun : '{{ date("Y") }}';
        }
    </script>

</body>
</html>
