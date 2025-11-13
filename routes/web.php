<?php

use App\Http\Controllers\barangController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DashboardController;


use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

Route::middleware('auth')->group(function(){
    

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::resource('user', UserController::class);
Route::resource('member', MemberController::class);
Route::resource('barang', barangController::class);
Route::resource('penjualan', PenjualanController::class);
Route::resource('detailpenjualan', DetailController::class);

Route::get('penjualan/cetak/{non_bon}', [PenjualanController::class, 'cetakStruk' ])->name('penjualan.cetak');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

