<?php

namespace App\Http\Controllers;

use App\Models\BookmMnagement;
use Illuminate\Http\Request;

class BookmMnagementController extends Controller
{
    public function dashboard()
    {
        return view("index");
    }

    public function showBooks()
    {
        $books = BookmMnagement::latest()->get();
        return view('booksShow', compact('books'));
    }

    public function showBookDetail(BookmMnagement $book)
    {
        return view('bookDetail', compact('book'));
    }


    /// ------- Resource -----------




    //  READ: Menampilkan semua daftar buku dengan paginasi
    public function index()
    {
        $books = BookmMnagement::latest()->get();
        return view('books.index', compact('books'));
    }
    // CREATE (Form): Menampilkan halaman formulir tambah buku
    public function create()
    {
        return view('books.create');
    }
    // CREATE (Proses Simpan): Validasi dan simpan data ke database
    public function store(Request $request)
    {
        $validated = $request->validate([
            'isbn'         => 'required|unique:bookm_mnagements,isbn|max:20',
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer',
            'stok'         => 'required|integer|min:0',
            'sinopsis'     => 'nullable|string',
        ]);

        BookmMnagement::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil ditambahkan!');
    }
    //READ (Detail): Menampilkan detail satu buku
    public function show(BookmMnagement $book)
    {
        return view('books.show', compact('book'));
    }

    // UPDATE (Form): Menampilkan halaman formulir edit buku
    public function edit(BookmMnagement $book)
    {
        return view('books.edit', compact('book'));
    }
    // UPDATE (Proses Ubah): Validasi dan perbarui data di database
    public function update(Request $request, BookmMnagement $book)
    {
        $validated = $request->validate([
            'isbn'         => 'required|max:20|unique:bookm_mnagements,isbn,' . $book->id,
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'required|string|max:255',
            'tahun_terbit' => 'required|digits:4|integer',
            'stok'         => 'required|integer|min:0',
            'sinopsis'     => 'nullable|string',
        ]);

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui!');
    }
    //  DELETE: Menghapus data buku dari database
    public function destroy(BookmMnagement $book)
    {
        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil dihapus!');
    }
}
