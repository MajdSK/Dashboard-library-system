<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dashboard web routes
|--------------------------------------------------------------------------
| These only return Blade views; all data comes from the API through
| public/js/app.js (see resources/views/partials/api-config.blade.php).
| Access control is done in the browser by App.guard() when
| APP_CONFIG.requireAuth is true. Add server-side middleware here if your
| backend team exposes session/cookie auth.
|
| View folder names match the project tree: admin / Owner / User.
*/

Route::get('/', fn () => redirect()->route('login'));
Route::view('/login', 'Authentication')->name('login');

// ---- Admin -------------------------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::view('/',        'admin.dashboard')->name('dashboard');
    Route::view('/users',   'admin.users')->name('users');
    Route::view('/owners',  'admin.owners')->name('owners');
    Route::view('/books',   'admin.books')->name('books');
    Route::view('/orders',  'admin.orders')->name('orders');
    Route::view('/reports', 'admin.reports')->name('reports');
});

// ---- Library owner -----------------------------------------------------
Route::prefix('owner')->name('owner.')->group(function () {
    Route::view('/',                  'Owner.dashboard')->name('dashboard');
    Route::view('/books',             'Owner.books')->name('books');
    Route::view('/books/create',      'Owner.book-form')->name('books.create');
    Route::get('/books/{id}/edit',    fn ($id) => view('Owner.book-form', ['bookId' => $id]))->name('books.edit');
    Route::view('/orders',            'Owner.orders')->name('orders');
    Route::view('/reports',           'Owner.reports')->name('reports');
});

// ---- Borrower ----------------------------------------------------------
Route::prefix('user')->name('user.')->group(function () {
    Route::view('/',                  'User.dashboard')->name('dashboard');
    Route::get('/books/{id}',         fn ($id) => view('User.book-details', ['bookId' => $id]))->name('books.show');
    Route::view('/orders/new',        'User.new-order')->name('orders.create');
    Route::view('/orders',            'User.orders')->name('orders');
    Route::view('/favorites',         'User.favorites')->name('favorites');
    Route::view('/reports',           'User.reports')->name('reports');
});
