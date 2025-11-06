<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UtsController;

Route::get('/', [UtsController::class, 'page1'])->name('uts.page1');
Route::get('/page2', [UtsController::class, 'page2'])->name('uts.page2');