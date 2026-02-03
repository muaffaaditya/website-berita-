<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

Route::get('/', [NewsController::class, 'index'])->name('home');
// Route untuk menangani klik pada box berita
Route::get('/detail/{category}/{slug}', [NewsController::class, 'show'])->name('news.show');