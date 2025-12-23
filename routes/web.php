<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::post('/flogin', [HomeController::class, 'flogin'])->name('flogin');
Route::get('/logout', [HomeController::class, 'logout'])->name('logout');

Route::prefix('dashboard')->group(function () {
    Route::get('/', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/{table}', [HomeController::class, 'dashboard'])->name('dashboard.table');
});

Route::post('/input/{table}', [AdminController::class, 'insert'])->name('admin.insert');
Route::put('/update/{table}/{id}', [AdminController::class, 'update'])->name('admin.update');
Route::post('/update/{table}/{id}', [AdminController::class, 'update'])->name('admin.update.post'); // For form submissions
Route::delete('/delete/{table}/{id}', [AdminController::class, 'delete'])->name('admin.delete');
Route::put('/updatedetail/{table}', [AdminController::class, 'updateDetail'])->name('admin.updateDetail');
Route::post('/updatedetail/{table}', [AdminController::class, 'updateDetail'])->name('admin.updateDetail.post'); // For form submissions
Route::delete('/deletedetail/{table}/{key1}/{key2}', [AdminController::class, 'deleteDetail'])->name('admin.deleteDetail');

// Print routes
Route::get('/print/invoice/{id}', function($id) {
    $invoice = \App\Models\Invoice::with(['pelanggan', 'pegawai'])->find($id);
    $table = \App\Models\DetailInvoice::with('item')->where('id_invoice', $id)->get();
    return view('print.invoice', compact('invoice', 'table'));
})->name('print.invoice');

Route::get('/print/pasok/{id}', function($id) {
    $pasok = \App\Models\Pasok::with(['pemasok', 'pegawai'])->find($id);
    $table = \App\Models\DetailPasok::with('bahanBaku')->where('id_pasok', $id)->get();
    return view('print.pasok', compact('pasok', 'table'));
})->name('print.pasok');

Route::get('/print/bahan-baku/{id}', function($id) {
    $item_detail = \App\Models\Item::find($id);
    $table = \App\Models\DetailBahanBaku::with('bahanBaku')->where('id_item', $id)->get();
    return view('print.bahan-baku', compact('item_detail', 'table'));
})->name('print.bahan-baku');

