<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>M-Book | Katalog Koleksi Buku</title>
    <link href="https://googleapis.com" rel="stylesheet">
    {{-- // masih pakai styling yg sama --}}
    @vite(['resources/css/books/index.css'])
</head>

<body>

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

            <!-- Otorisasi Tombol Kanan Atas -->
            @auth
                <div style="display: flex; gap: 8px; align-items: center;">
                    <a href="{{ Route::has('admin.index') ? route('admin.index') : (Route::has('books.index') ? route('books.index') : url('/admin')) }}"
                        class="btn btn-secondary">
                        Dashboard Admin
                    </a>

                    @if (Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-primary">Keluar</button>
                        </form>
                    @endif
                </div>
            @else
                <a href="{{ Route::has('login') ? route('login') : url('/login') }}" class="btn btn-secondary">
                    Masuk Admin
                </a>
            @endauth

        </div>
    </header>

    <!-- Main Content -->
    <main class="main-section">
        <div class="container">

            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <span class="badge">Katalog Perpustakaan Publik</span>
                    <h1>Daftar Koleksi Buku</h1>
                    <p class="subtitle">Telusuri koleksi buku, cek ketersediaan stok eksemplar, dan baca sinopsis
                        lengkapnya.</p>
                </div>

                <!-- Tombol Tambah hanya muncul jika Admin sedang login -->
                @auth
                    <div class="header-actions">
                        <a href="{{ Route::has('admin.create') ? route('admin.create') : (Route::has('books.create') ? route('books.create') : url('/admin/create')) }}"
                            class="btn btn-primary">
                            + Tambah Buku Baru
                        </a>
                    </div>
                @endauth

            </div>

            <!-- Ringkasan Statistik Katalog untuk Pengunjung -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Judul Koleksi</div>
                    <div class="stat-value">{{ $books->count() }}</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Buku Tersedia (Ready)</div>
                    <div class="stat-value">{{ $books->where('stok', '>', 0)->count() }} Judul</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Eksemplar di Rak</div>
                    <div class="stat-value">{{ $books->sum('stok') }} Eks</div>
                </div>
            </div>

            <!-- Card Tabel Katalog Buku -->
            <div class="table-card">
                <div class="table-toolbar">
                    <h3>Eksplorasi Katalog Buku</h3>
                    <div class="search-box">
                        <input type="text" id="searchInput" onkeyup="filterTable()"
                            placeholder="Cari ISBN, judul, penulis, atau penerbit...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="booksTable">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="14%">ISBN</th>
                                <th width="28%">Judul &amp; Sinopsis</th>
                                <th width="18%">Penulis</th>
                                <th width="15%">Penerbit &amp; Tahun</th>
                                <th width="10%">Status Stok</th>
                                <th width="10%" class="text-center">Aksi</th>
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
                                            {{ \Illuminate\Support\Str::limit($book->sinopsis ?? 'Tidak ada sinopsis.', 65, '...') }}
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
                                            <span class="stock-badge stock-safe">Tersedia ({{ $book->stok }})</span>
                                        @elseif ($book->stok > 0)
                                            <span class="stock-badge stock-low">Terbatas ({{ $book->stok }})</span>
                                        @else
                                            <span class="stock-badge stock-empty">Stok Habis</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="action-buttons">
                                            <!-- Semua user bisa melihat detail berdasarkan ID -->
                                            <a href="{{ route('books.detail', $book->id) }}" class="btn-icon btn-view"
                                                title="Lihat Detail Buku">Detail</a>

                                            <!-- Hanya Admin yang login bisa melihat tombol Edit & Hapus -->
                                            @auth
                                                <a href="{{ Route::has('admin.edit') ? route('admin.edit', $book->id) : (Route::has('books.edit') ? route('books.edit', $book->id) : url('/admin/' . $book->id . '/edit')) }}"
                                                    class="btn-icon btn-edit" title="Edit Buku">
                                                    Edit
                                                </a>

                                                <form
                                                    action="{{ Route::has('admin.destroy') ? route('admin.destroy', $book->id) : (Route::has('books.destroy') ? route('books.destroy', $book->id) : url('/admin/' . $book->id)) }}"
                                                    method="POST" style="display:inline;"
                                                    onsubmit="return confirm('Yakin ingin menghapus buku {{ $book->judul }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-icon btn-delete"
                                                        title="Hapus Buku">Hapus</button>
                                                </form>
                                            @endauth

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <div class="empty-box">
                                            <h4>Katalog Buku Masih Kosong</h4>
                                            <p>Belum ada koleksi buku yang dipublikasikan saat ini.</p>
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
