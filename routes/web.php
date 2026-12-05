<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

Route::get('/', [WebController::class, 'index'])->name('dashboard');
Route::get('/scan', [WebController::class, 'showScanPage'])->name('scan.page');
Route::post('/scan', [WebController::class, 'processScan'])->name('scan.process');   
Route::post('/clear-logs', [App\Http\Controllers\WebController::class, 'clearLogs'])->name('logs.clear');   
//awikawok