<?php

// use Illuminate\Support\Facades\Route;

// use App\Http\Controllers\HomeController;
// use App\Http\Controllers\BookController;
// use App\Http\Controllers\CategoryController;
// use App\Http\Controllers\ReviewController;
// use App\Http\Controllers\AuthController;

// // Home
// Route::get('/', [HomeController::class, 'index'])->name('home');

// // -------------------
// // AUTH PAGES (PUBLIC)
// // -------------------
// Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
// Route::post('/login', [AuthController::class, 'login']);

// Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
// Route::post('/register', [AuthController::class, 'register']);

// // -------------------
// // PUBLIC BROWSING
// // -------------------
// Route::get('/books', [BookController::class, 'index'])->name('books.index');
// Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
// Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// // -------------------
// // PROTECTED (AUTH)
// // -------------------
// Route::middleware('auth')->group(function () {

//     // logout
//     Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//     // Books (protected actions only)
//     Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
//     Route::post('/books', [BookController::class, 'store'])->name('books.store');
//     Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
//     Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
//     Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

//     // Categories (protected actions only)
//     Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
//     Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
//     Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
//     Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
//     Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

//     // Reviews
//     Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
//     Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
// });





use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AuthController;

//
// ----------------------------
// HOME
// ----------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');


//
// ----------------------------
// AUTH (PUBLIC)
// ----------------------------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);


//
// ----------------------------
// PUBLIC BROWSING
// ----------------------------
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');


//
// ----------------------------
// AUTH REQUIRED
// ----------------------------
Route::middleware('auth')->group(function () {

    // logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ---------------- BOOKS ----------------
    // IMPORTANT: create must be before /books/{book}
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');

    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    // ---------------- CATEGORIES ----------------
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // ---------------- REVIEWS ----------------
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});


//
// ----------------------------
// SHOW ROUTES (LAST)
// VERY IMPORTANT: must be last
// ----------------------------
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
