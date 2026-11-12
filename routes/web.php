<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookmMnagementController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/', [BookmMnagementController::class, 'dashboard'])->name('dashboard');


Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});



Route::middleware(['auth'])->group(function () {
    Route::resource('admin', BookmMnagementController::class)->names('books')->parameters(['admin' => 'book']);;
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// user biasa yang akses 
Route::get('/books', [BookmMnagementController::class, 'showBooks'])->name('books.public');
Route::get('/books/{book}', [BookmMnagementController::class, 'showBookDetail'])->name('books.detail');


// Route::get('/books', [BookmMnagementController::class, 'index'])->name('books.index');
// Route::get('/books/create', [BookmMnagementController::class, 'create'])->name('books.create');
// Route::post('/books', [BookmMnagementController::class, 'store'])->name('books.store');
// Route::get('/books/{book}', [BookmMnagementController::class, 'show'])->name('books.show');
// Route::get('/books/{book}/edit', [BookmMnagementController::class, 'edit'])->name('books.edit');
// Route::put('/books/{book}', [BookmMnagementController::class, 'update'])->name('books.update');
// Route::delete('/books/{book}', [BookmMnagementController::class, 'destroy'])->name('books.destroy');
