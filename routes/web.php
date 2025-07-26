<?php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::resource('produk', ProdukController::class);
});
