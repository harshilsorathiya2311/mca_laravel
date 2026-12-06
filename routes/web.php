<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', [TestController::class, 'index'])->name('home');
Route::get('/about', [TestController::class, 'about'])->name('about');
Route::get('/fetch', [TestController::class, 'fetch'])->name('fetch');
Route::get('/add', [TestController::class, 'add'])->name('add');
Route::post('/store', [TestController::class, 'store'])->name('store');

Route::get('/edit/{id}', [TestController::class, 'edit'])->name('edit');
Route::post('/update/{id}', [TestController::class, 'update'])->name('update');

Route::get('/delete/{id}', [TestController::class, 'delete'])->name('delete');