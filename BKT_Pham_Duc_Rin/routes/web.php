<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\SanPhamController;
Route::resource('sanpham',SanPhamController::class);
Route::get('/sanpham/restore/{id}',[SanPhamController::class,'restore'])->name('sanpham.restore');