<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama' => 'Mochamad Roby Aliansyah',
        'kelas' => 'D4SM-48-05',
        'nim' => '707082400022',
    ]);
});

Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];
    return view('pages.latihan', ['matakuliah' => $matakuliah]);
});

Route::view('/contact', 'pages.contact');

Route::get('/product', [ProductController::class, 'index']);

Route::get('/product/addProduct', [ProductController::class, 'addProduct']);

Route::post('/product', [ProductController::class, 'store']);

// Detail produk
Route::get('/product/{id}', [ProductController::class, 'show']);

// Form edit
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);

// Simpan perubahan
Route::put('/product/{id}', [ProductController::class, 'update']);

// Hapus data
Route::delete('/product/{id}', [ProductController::class, 'destroy']);

// ===== ROUTE CATEGORY (resource) =====
Route::resource('/category', CategoryController::class);