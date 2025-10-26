<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', ['title' => 'Dashboard Kevien']);
});
Route::get('/master', function () {
    return view('master', ['title' => 'Master Kevien']);
});
Route::get('/transaksi', function () {
    return view('transaksi', ['title' => 'Transaksi Kevien']);
});
Route::get('/laporan', function () {
    return view('laporan', ['title' => 'Laporan Kevien']);
});
