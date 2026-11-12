<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Book | Manajemen Data Buku</title>
    <link href="https://googleapis.com" rel="stylesheet">
        @vite(["resources/css/books/index.css"])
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
            <a href="{{ route('books.create') }}" class="btn btn-secondary">+ Tambah Buku</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-section">
        <div class="container">

            <!-- Alert Notifikasi Sukses (Jika ada session) -->
            @if (session('success'))
                <div class="alert-success">
                    <span>✓</span> {{ session('success') }}
                </div>
            @endif

            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <span class="badge">Dashboard Inventaris</span>
                    <h1>Manajemen Koleksi Buku</h1>
                    <p class="subtitle">Kelola katalog buku, informasi penerbitan, sinopsis, dan ketersediaan stok.</p>
                </div>
                <div class="header-actions">
                    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah Buku Baru</a>
                </div>
            </div>

            <!-- Ringkasan Statistik Cepat -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Judul Buku</div>
                    <div class="stat-value">{{ $books->count() }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Eksemplar (Stok)</div>
                    <div class="stat-value">{{ $books->sum('stok') }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Stok Menipis (&lt; 5)</div>
                    <div class="stat-value text-amber">{{ $books->where('stok', '<', 5)->count() }}</div>
                </div>
            </div>

            <!-- Card Tabel Data Buku -->
            <div class="table-card">
                <div class="table-toolbar">
                    <h3>Daftar Katalog Buku</h3>
                    <div class="search-box">
                        <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari ISBN, judul, penulis, atau penerbit...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="booksTable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="14%">ISBN</th>
                                <th width="26%">Judul &amp; Sinopsis</th>
                                <th width="18%">Penulis</th>
                                <th width="15%">Penerbit &amp; Tahun</th>
                                <th width="10%">Stok</th>
                                <th width="12%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($books as $index => $book)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="isbn-badge">{{ $book->isbn }}</span>
                                    </td>
                                    <td>
                                        <div class="book-title">{{ $book->judul }}</div>
                                        <p class="book-synopsis" title="{{ $book->sinopsis }}">
                                            {{ \Illuminate\Support\Str::limit($book->sinopsis, 65, '...') }}
                                        </p>
                                    </td>
                                    <td>
                                        <div class="author-name">{{ $book->penulis }}</div>
                                    </td>
                                    <td>
                                        <div class="publisher-name">{{ $book->penerbit }}</div>
                                        <span class="year-tag">Tahun {{ $book->tahun_terbit }}</span>
                                    </td>
                                    <td>
                                        @if ($book->stok > 5)
                                            <span class="stock-badge stock-safe">{{ $book->stok }} Eks</span>
                                        @elseif ($book->stok > 0)
                                            <span class="stock-badge stock-low">{{ $book->stok }} Eks</span>
                                        @else
                                            <span class="stock-badge stock-empty">Habis (0)</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="action-buttons">
                                            <a href="{{ route('books.show', $book->id) }}" class="btn-icon btn-view" title="Detail Sinopsis">Detail</a>
                                            <a href="{{ route('books.edit', $book->id) }}" class="btn-icon btn-edit" title="Edit Buku">Edit</a>
                                            <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->judul }}?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-icon btn-delete" title="Hapus Buku">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <div class="empty-box">
                                            <h4>Belum Ada Data Buku</h4>
                                            <p>Silakan tambahkan koleksi buku pertama Anda ke dalam sistem M-Book.</p>
                                            <a href="{{ route('books.create') }}" class="btn btn-secondary" style="margin-top: 12px;">+ Tambah Buku Sekarang</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- Script Sederhana untuk Pencarian Real-time di Tabel -->
    <script>
        function filterTable() {
            const input = document.getElementById("searchInput");
            const filter = input.value.toLowerCase();
            const table = document.getElementById("booksTable");
            const tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let rowText = tr[i].textContent.toLowerCase();
                if (rowText.includes(filter)) {
                    tr[i].style.display = "";
                } else {
                    tr[i].style.display = "none";
                }
            }
        }
    </script>

</body>
</html>
