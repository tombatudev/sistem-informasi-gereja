<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController; // jika pakai controller

// Route langsung ke view (sementara)
Route::get('/dashboard', function () {
    return view('dashboard');
});